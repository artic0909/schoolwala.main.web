<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Subscribers;

class Student extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'class_id',
        'gp_id',
        'gp_free_trial_end_date',
        'student_id',
        'student_name',
        'parent_name',
        'email',
        'mobile',
        'age',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'gp_free_trial_end_date' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->student_name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function subscribers()
    {
        return $this->hasMany(Subscribers::class, 'student_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function groundPartner()
    {
        return $this->belongsTo(GroundPartner::class, 'gp_id');
    }

    public function gp()
    {
        return $this->groundPartner();
    }

    public function gpReferrals()
    {
        return $this->hasMany(GpReferral::class, 'student_id');
    }

    public function classHistories()
    {
        return $this->hasMany(StudentClassHistory::class, 'student_id')->orderBy('id', 'desc');
    }

    public function getPaymentStatusAttribute(): string
    {
        if ($this->type === 'waiver') {
            return 'Waiver';
        }

        // Check subscribers first
        $subscriber = $this->subscribers ? (
            $this->subscribers->firstWhere('class_id', $this->class_id)
            ?? $this->subscribers->sortByDesc('id')->first()
        ) : null;

        if ($subscriber) {
            if ($subscriber->status === 'active' && $subscriber->expiry_date) {
                if (\Carbon\Carbon::parse($subscriber->expiry_date)->endOfDay()->isPast()) {
                    return 'Expired';
                }
                return 'Active';
            } elseif ($subscriber->status === 'inactive') {
                return 'Expired';
            } elseif ($subscriber->status === 'pending') {
                return 'Pending';
            }
        }

        // Check transactions if any
        if ($this->transactions) {
            $lastTx = $this->transactions->where('status', 'success')->sortByDesc('created_at')->first();
            if ($lastTx) {
                if ($lastTx->created_at && $lastTx->created_at->addDays(30)->isPast()) {
                    return 'Expired';
                }
                return 'Active';
            }
        }

        return 'Not Subscribed';
    }

    /**
     * Generate a unique, board-aware Student ID (e.g., 26-SW-CBSE-CLASS8-01).
     */
    public static function generateStudentId($classId): string
    {
        $year = date('y');
        $prefix = 'SW';

        $class = Classes::with('board')->find($classId);
        $className = $class ? strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $class->name)) : 'CLASS';

        $boardPart = '';
        if ($class && $class->board && !empty($class->board->name)) {
            $boardCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $class->board->name));
            $boardPart = $boardCode !== '' ? "-{$boardCode}" : '';
        }

        $idPrefix = "{$year}-{$prefix}{$boardPart}-{$className}-";

        $lastStudent = self::where('student_id', 'like', $idPrefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $lastNumber = 0;
        if ($lastStudent && preg_match('/-(\d+)$/', $lastStudent->student_id, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        do {
            $lastNumber++;
            $nextNumber = str_pad($lastNumber, 2, '0', STR_PAD_LEFT);
            $candidate = $idPrefix . $nextNumber;
        } while (self::where('student_id', $candidate)->exists());

        return $candidate;
    }

    /**
     * Get the end date of GP free trial access if applicable.
     * Uses the stored date from registration when available so later admin GP edits
     * do not retroactively change existing students' trial durations.
     */
    public function getGpFreeTrialEndDateAttribute($value)
    {
        if (!empty($value)) {
            return Carbon::parse($value);
        }

        // Fallback for legacy students registered before gp_free_trial_end_date was stored
        $gp = $this->groundPartner;
        if (!$gp || !$gp->free_flag || (int) $gp->no_of_free_days <= 0 || !$this->created_at) {
            return null;
        }

        return $this->created_at->copy()->addDays((int) $gp->no_of_free_days)->endOfDay();
    }

    /**
     * Check if student currently has active GP free trial access.
     */
    public function hasActiveGpFreeAccess(): bool
    {
        $endDate = $this->gp_free_trial_end_date;
        if (!$endDate) {
            return false;
        }

        return now()->lessThanOrEqualTo($endDate);
    }

    /**
     * Check if student can access paid content for a given class (waiver, GP free trial, or active subscription).
     */
    public function hasClassAccess($classId): bool
    {
        if ($this->type === 'waiver') {
            return true;
        }

        if ($this->hasActiveGpFreeAccess() && (int) $this->class_id === (int) $classId) {
            return true;
        }

        return Subscribers::where('student_id', $this->id)
            ->where('class_id', $classId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', now());
            })
            ->exists();
    }
}
