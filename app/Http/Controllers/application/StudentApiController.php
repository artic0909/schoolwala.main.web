<?php

namespace App\Http\Controllers\application;

use App\Helpers\ImageHelper;
use App\Models\Classes;
use App\Models\StudentProfile;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Video;
use App\Models\Subscribers;
use App\Models\Fees;
use App\Models\ContactUs;
use App\Models\WaverRequest;
use App\Models\PasswordReset;
use App\Models\StudentTest;
use App\Models\Transaction;
use App\Models\GpReferral;
use App\Mail\EnquirySend;
use App\Mail\EnquiryRecieved;
use App\Mail\WaiverReceived;
use App\Mail\SubscriptionMailFromStudent;
use App\Mail\SubscriptionActivateInactiveMail;
use App\Models\StudentClassHistory;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class StudentApiController extends AppController
{
    // ===============================================================================================
    // HELPER: Check if student has active subscription for a class
    // ===============================================================================================
    private function hasActiveSubscription($studentId, $classId)
    {
        $student = Student::find($studentId);
        if (!$student) {
            return false;
        }

        return $student->hasClassAccess($classId);
    }

    // ===============================================================================================
    // PROFILE & AUTHENTICATION
    // ===============================================================================================

    /**
     * Get Student Profile.
     */
    public function getProfile(Request $request)
    {
        $student = $request->user();

        // Sync profile stats with actual test data (Self-healing)
        $totalScore = (int) StudentTest::where('student_id', $student->id)->sum('score');
        $totalTests = (int) StudentTest::where('student_id', $student->id)->count();

        $profile = StudentProfile::firstOrCreate(
            ['student_id' => $student->id],
            ['no_practise_test' => 0, 'total_practise_test_score' => 0]
        );

        // Always update to ensure latest data
        $profile->total_practise_test_score = $totalScore;
        $profile->no_practise_test = $totalTests;
        $profile->save();

        $class = Classes::with('board')->find($student->class_id);
        $classHistories = StudentClassHistory::where('student_id', $student->id)
            ->with('class.board')
            ->orderBy('id', 'desc')
            ->get();
        $hasGpFreeTrial = $student->hasActiveGpFreeAccess();
        $gpFreeTrialEndDate = $student->gp_free_trial_end_date
            ? $student->gp_free_trial_end_date->format('d M Y')
            : null;

        return $this->sendResponse([
            'student' => $student,
            'profile' => $profile,
            'class_details' => $class,
            'class_histories' => $classHistories,
            'has_gp_free_trial' => $hasGpFreeTrial,
            'gp_free_trial_end_date' => $gpFreeTrialEndDate,
        ], 'Profile retrieved successfully.');
    }

    /**
     * Promote student to another class (archives current class & roll ID).
     */
    public function promoteClass(Request $request)
    {
        $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
        ]);

        $student = $request->user();
        $newClassId = (int) $request->class_id;

        if ($newClassId === (int) $student->class_id) {
            return $this->sendError('You are already enrolled in this class.', [], 422);
        }

        $newClass = Classes::with('board')->findOrFail($newClassId);

        DB::transaction(function () use ($student, $newClassId) {
            // 1. Archive current class & roll number
            StudentClassHistory::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'roll_number' => $student->student_id,
                'account_type' => $student->type ?? 'regular',
                'promoted_at' => now(),
            ]);

            // 2. Update student to new class with new board-aware student_id
            $student->class_id = $newClassId;
            $student->student_id = Student::generateStudentId($newClassId);
            $student->save();

            // 3. If waiver student, ensure active waiver subscription exists for new class
            if ($student->type === 'waiver') {
                $fees = Fees::where('class_id', $newClassId)->first() ?? Fees::first();
                if ($fees) {
                    Subscribers::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $newClassId,
                        ],
                        [
                            'fees_id' => $fees->id,
                            'subscription_type' => 'waiver',
                            'payment_mode' => 'waiver',
                            'amount' => 0,
                            'status' => 'active',
                            'subscription_date' => now()->toDateString(),
                            'expiry_date' => null,
                        ]
                    );
                }
            }
        });

        $student->refresh();
        $student->load('classes.board', 'groundPartner');
        $boardLabel = $newClass->board ? ' (' . $newClass->board->name . ')' : '';

        return $this->sendResponse([
            'student' => $student,
            'class_details' => $newClass,
        ], "Promoted to {$newClass->name}{$boardLabel}! Your new Student ID is {$student->student_id}.");
    }

    /**
     * Switch student back to an archived class from Academic History.
     */
    public function switchClass(Request $request, $historyId)
    {
        $student = $request->user();

        $history = StudentClassHistory::where('id', $historyId)
            ->where('student_id', $student->id)
            ->with('class.board')
            ->first();

        if (!$history) {
            return $this->sendError('Academic history record not found.', [], 404);
        }

        $targetClassId = $history->class_id;
        $targetRollNumber = $history->roll_number;

        if ((int) $targetClassId === (int) $student->class_id) {
            return $this->sendError('You are already in this class.', [], 422);
        }

        DB::transaction(function () use ($student, $history, $targetClassId, $targetRollNumber) {
            $oldActiveClassId = $student->class_id;
            $oldActiveRollNumber = $student->student_id;

            $history->update([
                'class_id' => $oldActiveClassId,
                'roll_number' => $oldActiveRollNumber,
                'account_type' => $student->type ?? 'regular',
                'promoted_at' => now(),
            ]);

            $student->class_id = $targetClassId;
            $student->student_id = $targetRollNumber;
            $student->save();
        });

        $student->refresh();
        $student->load('classes.board', 'groundPartner');
        $targetClass = $history->class;
        $boardLabel = ($targetClass && $targetClass->board) ? ' (' . $targetClass->board->name . ')' : '';
        $className = $targetClass ? $targetClass->name : 'selected class';

        return $this->sendResponse([
            'student' => $student,
            'class_details' => $targetClass,
        ], "Switched back to {$className}{$boardLabel} (ID: {$targetRollNumber}).");
    }

    /**
     * Update Student Profile (Name, Image).
     */
    public function updateProfile(Request $request)
    {
        $student = $request->user();

        if ($request->has('student_name')) {
            $student->student_name = $request->student_name;
            $student->save();
        }

        $profile = StudentProfile::firstOrCreate(['student_id' => $student->id]);

        if ($request->hasFile('profile_image')) {
            if ($profile->profile_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->profile_image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->profile_image);
            }
            $path = ImageHelper::compressAndStore(
                $request->file('profile_image'),
                'profile_images',
                'public',
                800,
                75
            );
            $profile->profile_image = $path;
            $profile->profile_icon = null;
        } elseif ($request->filled('profile_icon')) {
            $profile->profile_icon = $request->profile_icon;
            $profile->profile_image = null;
        }

        if ($request->has('interest_in')) {
            $profile->interest_in = json_encode($request->interest_in);
        }

        $profile->save();

        return $this->sendResponse($profile, 'Profile updated successfully.');
    }

    /**
     * Change Password.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed'
        ]);

        $student = $request->user();

        if (!Hash::check($request->current_password, $student->password)) {
            return $this->sendError('Invalid current password', [], 400);
        }

        $student->password = Hash::make($request->new_password);
        $student->save();

        return $this->sendResponse([], 'Password changed successfully.');
    }

    // ===============================================================================================
    // CLASS → SUBJECTS → CHAPTERS → VIDEOS HIERARCHY
    // ===============================================================================================

    /**
     * Get My Class with Subjects (Class-wise structure).
     * Returns the student's registered class with all subjects.
     */
    public function getMyClass(Request $request)
    {
        $student = $request->user();

        $class = Classes::with([
            'subjects' => function ($query) {
                $query->withCount('chapters');
            },
            'fees',
            'board',
        ])
            ->find($student->class_id);

        if (!$class) {
            return $this->sendError('Class not found assigned to student.', [], 404);
        }

        // Check if student has active subscription (includes waiver & GP free trial)
        $hasSubscription = $this->hasActiveSubscription($student->id, $class->id);

        // Add subscription & GP free trial status to response
        $class->has_active_subscription = $hasSubscription;
        $class->has_gp_free_trial = $student->hasActiveGpFreeAccess();
        $class->gp_free_trial_end_date = $student->gp_free_trial_end_date
            ? $student->gp_free_trial_end_date->format('d M Y')
            : null;

        return $this->sendResponse($class, 'Class with subjects retrieved successfully.');
    }

    /**
     * Get Subject with Chapters (Subject-wise structure).
     * Shows all chapters for a subject with lock status.
     * ALL chapters require active subscription.
     */
    public function getSubjectChapters(Request $request, $subjectId)
    {
        $student = $request->user();

        $subject = Subject::with([
            'chapters' => function ($q) {
                $q->withCount('videos')->orderBy('id', 'asc');
            }
        ])->find($subjectId);

        if (!$subject) {
            return $this->sendError('Subject not found.', [], 404);
        }

        // Check for active subscription
        $hasSubscription = $this->hasActiveSubscription($student->id, $subject->class_id);

        // Transform chapters to add lock status and index
        $chapters = $subject->chapters->map(function ($chapter, $index) use ($hasSubscription) {
            return [
                'id' => $chapter->id,
                'chapter_name' => $chapter->name,
                'chapter_description' => $chapter->description,
                'videos_count' => $chapter->videos_count,
                'is_locked' => !$hasSubscription, // ALL chapters locked if no subscription
                'chapter_index' => $index + 1
            ];
        });

        return $this->sendResponse([
            'subject' => [
                'id' => $subject->id,
                'subject_name' => $subject->name,
                'subject_description' => $subject->description,
                'class_id' => $subject->class_id
            ],
            'chapters' => $chapters,
            'has_subscription' => $hasSubscription,
            'total_chapters' => $chapters->count(),
            'unlocked_chapters' => $hasSubscription ? $chapters->count() : 0 // 0 unlocked if no sub
        ], 'Subject chapters retrieved successfully.');
    }

    /**
     * Get Chapter with Videos (Chapter-wise structure).
     * Only accessible if:
     * - Student has active subscription (for ALL chapters)
     */
    public function getChapterVideos(Request $request, $chapterId)
    {
        $student = $request->user();

        $chapter = Chapter::with(['videos', 'subject'])->find($chapterId);

        if (!$chapter) {
            return $this->sendError('Chapter not found.', [], 404);
        }

        // Check subscription
        $hasSubscription = $this->hasActiveSubscription($student->id, $chapter->subject->class_id);

        // Enforce strict access control for ALL chapters
        if (!$hasSubscription) {
            return $this->sendError(
                'This chapter is locked. Please subscribe to unlock course content.',
                [
                    'is_locked' => true,
                    'requires_subscription' => true
                ],
                403
            );
        }

        // Pre-fetch submitted tests for these videos
        $submittedVideoIds = [];
        if ($chapter->videos->isNotEmpty()) {
            $submittedVideoIds = StudentTest::where('student_id', $student->id)
                ->whereIn('video_id', $chapter->videos->pluck('id'))
                ->pluck('video_id')
                ->toArray();
        }

        // Return videos with additional info
        return $this->sendResponse([
            'chapter' => [
                'id' => $chapter->id,
                'chapter_name' => $chapter->name,
                'chapter_description' => $chapter->description,
                'subject_id' => $chapter->subject_id,
                'subject_name' => $chapter->subject->name
            ],
            'videos' => $chapter->videos->map(function ($video) use ($submittedVideoIds) {
                return [
                    'id' => $video->id,
                    'video_title' => $video->video_title,
                    'video_description' => $video->video_description,
                    'video_link' => $video->video_link,
                    'video_thumbnail' => $video->video_thumbnail,
                    'note_link' => $video->note_link,
                    'duration' => $video->duration,
                    'likes' => $video->likes ?? 0,
                    'views' => $video->views ?? 0,
                    'has_practice_test' => !empty($video->questions),
                    'has_submitted_test' => in_array($video->id, $submittedVideoIds)
                ];
            }),
            'is_locked' => false,
            'is_first_chapter' => false, // Concept of free first chapter removed
        ], 'Chapter videos retrieved successfully.');
    }

    // ===============================================================================================
    // VIDEO INTERACTION
    // ===============================================================================================

    /**
     * Get Video Details (Play).
     * Check if video's chapter is accessible before showing details.
     */
    public function getVideoDetails(Request $request, $videoId)
    {
        $student = $request->user();

        $video = Video::with(['chapter.subject'])->find($videoId);

        if (!$video) {
            return $this->sendError('Video not found.', [], 404);
        }

        $chapter = $video->chapter;

        // Strict Subscription Check
        $hasSubscription = $this->hasActiveSubscription($student->id, $chapter->subject->class_id);

        if (!$hasSubscription) {
            return $this->sendError(
                'This video is locked. Please subscribe to access.',
                ['is_locked' => true],
                403
            );
        }

        $feedbacks = Feedback::where('video_id', $videoId)
            ->with('student')
            ->orderBy('id', 'desc')
            ->get();

        return $this->sendResponse([
            'video' => $video,
            'feedbacks' => $feedbacks,
            'chapter_info' => [
                'id' => $chapter->id,
                'name' => $chapter->name,
                'subject_name' => $chapter->subject->name
            ]
        ], 'Video details retrieved.');
    }

    /**
     * Like a Video.
     */
    public function likeVideo(Request $request)
    {
        $request->validate(['video_id' => 'required|integer|exists:videos,id']);

        $video = Video::findOrFail($request->video_id);
        $video->increment('likes');

        return $this->sendResponse(['likes' => $video->likes], 'Video liked successfully.');
    }

    /**
     * Submit Feedback for Video.
     */
    public function submitFeedback(Request $request)
    {
        $request->validate([
            'video_id' => 'required|integer|exists:videos,id',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'required|string',
        ]);

        $student = $request->user();

        $feedback = Feedback::create([
            'student_id' => $student->id,
            'video_id' => $request->video_id,
            'rating' => $request->rating,
            'feedback' => $request->feedback,
        ]);

        return $this->sendResponse($feedback, 'Feedback submitted successfully.');
    }

    // ===============================================================================================
    // PRACTICE TEST
    // ===============================================================================================

    /**
     * Get Practice Test for a Video.
     */
    public function getPracticeTest(Request $request, $videoId)
    {
        $student = $request->user();
        $video = Video::with(['chapter.subject'])->findOrFail($videoId);

        // Check access
        $chapter = $video->chapter;
        $hasSubscription = $this->hasActiveSubscription($student->id, $chapter->subject->class_id);

        if (!$hasSubscription) {
            return $this->sendError('This test is locked. Please subscribe to access.', ['is_locked' => true], 403);
        }

        $forceJson = function ($data) {
            return is_string($data) ? json_decode($data, true) : $data;
        };

        $questions = $forceJson($video->questions);
        $answers = $forceJson($video->answers);

        if (!is_array($answers)) {
            $answers = array_map('trim', explode(',', $answers));
        }

        foreach ($answers as &$ans) {
            if (is_string($ans)) {
                $decoded = json_decode($ans, true);
                $ans = (json_last_error() === JSON_ERROR_NONE) ? $decoded : array_map('trim', explode(',', $ans));
            }
        }

        $submittedTest = StudentTest::where('student_id', $student->id)
            ->where('video_id', $videoId)
            ->first();

        return $this->sendResponse([
            'questions' => $questions,
            'options' => $answers,
            'correct_answers' => $forceJson($video->correct_answers), // Included for review
            'submitted_test' => $submittedTest,
            'video_title' => $video->video_title
        ], 'Practice test retrieved.');
    }

    /**
     * Submit Practice Test.
     */
    public function submitPracticeTest(Request $request)
    {
        $request->validate([
            'video_id' => 'required|exists:videos,id',
            'answers' => 'required|array',
        ]);

        $student = $request->user();
        $videoId = $request->video_id;
        $studentAnswers = $request->answers;

        $video = Video::findOrFail($videoId);

        $correctAnswers = $video->correct_answers;
        if (is_string($correctAnswers)) {
            $correctAnswers = json_decode($correctAnswers, true);
        }

        // Calculate score (2 marks per correct answer)
        $score = 0;
        foreach ($studentAnswers as $index => $answer) {
            if (isset($correctAnswers[$index]) && strtolower($answer) == strtolower($correctAnswers[$index])) {
                $score += 2;
            }
        }

        // Store or update student test
        $studentTest = StudentTest::updateOrCreate(
            ['student_id' => $student->id, 'video_id' => $videoId],
            ['student_answers' => $studentAnswers, 'score' => $score]
        );

        // Update student profile
        $studentProfile = StudentProfile::firstOrCreate(
            ['student_id' => $student->id],
            ['no_practise_test' => 0, 'total_practise_test_score' => 0]
        );

        // Increment the number of tests and add the score
        $studentProfile->increment('no_practise_test'); // +1
        $studentProfile->increment('total_practise_test_score', $score); // + current score

        return $this->sendResponse([
            'score' => $score,
            'total_questions' => count($correctAnswers ?? []),
            'correct_answers' => $correctAnswers, // Included for rectification
            'student_test' => $studentTest
        ], 'Test submitted successfully.');
    }

    // ===============================================================================================
    // SUBSCRIPTION & PAYMENTS
    // ===============================================================================================

    /**
     * Get Payment Info (Fees for student's class).
     */
    public function getPaymentInfo(Request $request)
    {
        $student = $request->user();

        $class = Classes::with('fees')->find($student->class_id);

        if (!$class) {
            return $this->sendError('Class not found.', [], 404);
        }

        $fees = $class->fees->first();

        if (!$fees) {
            return $this->sendError('No fees information available for this class.', [], 404);
        }

        // QR image is stored via public disk: storage/app/public/fees_qr/
        // Database path: 'fees_qr/image.png'
        // Access via storage symlink: public/storage/fees_qr/image.png
        // Generate full URL: https://domain.com/storage/fees_qr/image.png
        $fees->qrimage_url = $fees->qrimage
            ? asset('storage/' . $fees->qrimage)
            : null;

        \Log::info('QR Image Path: ' . $fees->qrimage);
        \Log::info('QR Image URL: ' . $fees->qrimage_url);

        $hasSubscription = $this->hasActiveSubscription($student->id, $class->id);

        $currentSubscription = Subscribers::where('student_id', $student->id)
            ->where('class_id', $class->id)
            ->orderBy('subscription_date', 'desc')
            ->first();
            
        $latestTransaction = Transaction::where('student_id', $student->id)
            ->where('class_id', $class->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $hasGpFreeTrial = $student->hasActiveGpFreeAccess();
        $gpFreeTrialEndDate = $student->gp_free_trial_end_date
            ? $student->gp_free_trial_end_date->format('d M Y')
            : null;

        return $this->sendResponse([
            'class' => [
                'id' => $class->id,
                'name' => $class->name,
            ],
            'fees' => [
                'id' => $fees->id,
                'amount' => $fees->amount,
                'qrimage_url' => $fees->qrimage_url,
            ],
            'is_waiver' => $student->type === 'waiver',
            'has_gp_free_trial' => $hasGpFreeTrial,
            'gp_free_trial_end_date' => $gpFreeTrialEndDate,
            'has_active_subscription' => $hasSubscription,
            'current_subscription' => $currentSubscription,
            'latest_transaction' => $latestTransaction,
        ], 'Payment information retrieved.');
    }


    /**
     * Store Payment / Upload Receipt.
     */
    public function storePayment(Request $request)
    {
        $student = $request->user();

        if ($student->type === 'waiver') {
            return $this->sendResponse([], 'Your waiver account has full free access to all courses and features. No payment is required.');
        }

        $request->validate([
            'student_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'class_id' => 'required|exists:classes,id',
            'fees_id' => 'required|exists:fees,id',
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $file = $request->file('receipt');
            $filename = time() . '_' . $student->id . '.' . $file->getClientOriginalExtension();
            $receiptPath = $file->storeAs('receipts', $filename, 'public');
        }

        $existingSubscriber = Subscribers::where('student_id', $student->id)
            ->where('class_id', $request->class_id)
            ->where('fees_id', $request->fees_id)
            ->first();

        if ($existingSubscriber) {
            $existingSubscriber->update([
                'reciptimage' => $receiptPath,
                'subscription_date' => now(),
                'status' => 'pending'
            ]);
            $message = 'Payment receipt updated successfully! Waiting for admin verification.';
        } else {
            Subscribers::create([
                'student_id' => $student->id,
                'class_id' => $request->class_id,
                'fees_id' => $request->fees_id,
                'reciptimage' => $receiptPath,
                'subscription_date' => now(),
                'expiry_date' => now()->addMonth(),
                'status' => 'pending'
            ]);
            $message = 'Payment submitted successfully! Waiting for admin verification.';

            $fee = Fees::find($request->fees_id);
            Mail::to('team.schoolwala@gmail.com')
                ->cc($student->email)
                ->send(new SubscriptionMailFromStudent([
                            'student_name' => $request->student_name,
                            'email' => $request->email,
                            'phone' => $request->phone,
                            'class_id' => $request->class_id,
                            'fees_id' => $request->fees_id,
                            'amount' => $fee->amount,
                            'receipt' => $receiptPath
                        ]));
        }

        return $this->sendResponse([], $message);
    }

    /**
     * Create Razorpay Order.
     */
    public function createRazorpayOrder(Request $request)
    {
        $student = $request->user();

        if ($student->type === 'waiver') {
            return $this->sendResponse([], 'Your waiver account has full free access. No payment is required.');
        }

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'fees_id' => 'required|exists:fees,id',
        ]);

        $student = $request->user();
        $fees = Fees::findOrFail($request->fees_id);

        try {
            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            
            $orderData = [
                'receipt' => 'receipt_' . $student->id . '_' . time(),
                'amount' => (int) round($fees->amount * 100), // amount in paise
                'currency' => 'INR'
            ];
            
            $order = $api->order->create($orderData);
            
            return $this->sendResponse([
                'order_id' => $order['id'],
                'amount' => $fees->amount,
                'key' => config('services.razorpay.key'),
                'currency' => 'INR',
            ], 'Razorpay order created successfully.');
        } catch (\Exception $e) {
            return $this->sendError('Failed to create Razorpay order.', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Verify Razorpay Payment and Activate Subscription.
     */
    public function verifyRazorpayPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'fees_id' => 'required|exists:fees,id',
        ]);

        $student = $request->user();
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            // Verify signature
            $attributes = array(
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            );
            $api->utility->verifyPaymentSignature($attributes);
        } catch (\Exception $e) {
            return $this->sendError('Payment verification failed.', ['error' => $e->getMessage()], 400);
        }

        $fees = Fees::findOrFail($request->fees_id);
        
        // Fetch payment details to get payment method (optional but good for records)
        $paymentMethod = null;
        try {
            $payment = $api->payment->fetch($request->razorpay_payment_id);
            $paymentMethod = $payment->method;
        } catch (\Exception $e) {
            // Log error or ignore if fetch fails
        }

        // Save Transaction
        Transaction::create([
            'student_id' => $student->id,
            'class_id' => $request->class_id,
            'amount' => $fees->amount,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_signature' => $request->razorpay_signature,
            'payment_method' => $paymentMethod,
            'status' => 'success',
        ]);

        // If student is linked with a Ground Partner, update/record payment in gp_referrals
        if ($student->gp_id) {
            $referral = GpReferral::firstOrNew([
                'gp_id' => $student->gp_id,
                'student_id' => $student->id,
            ]);
            $referral->payment_id = $request->razorpay_payment_id;
            $referral->amount = $fees->amount;
            $referral->payment_status = 'paid';
            if (!$referral->date) {
                $referral->date = now()->toDateString();
            }
            $referral->save();
        }

        // Update/Create Subscriber
        $existingSubscriber = Subscribers::where('student_id', $student->id)
            ->where('class_id', $request->class_id)
            ->where('fees_id', $request->fees_id)
            ->first();

        if ($existingSubscriber) {
            $existingSubscriber->update([
                'subscription_date' => now(),
                'expiry_date' => now()->addDays(30),
                'status' => 'active'
            ]);
        } else {
            Subscribers::create([
                'student_id' => $student->id,
                'class_id' => $request->class_id,
                'fees_id' => $request->fees_id,
                'subscription_date' => now(),
                'expiry_date' => now()->addDays(30),
                'status' => 'active'
            ]);
        }

        $class = Classes::find($request->class_id);
        
        // Send email to admin
        Mail::to('team.schoolwala@gmail.com')
            ->cc($student->email)
            ->send(new SubscriptionMailFromStudent([
                'student_name' => $student->student_name,
                'email' => $student->email,
                'phone' => $student->mobile ?? '',
                'class_id' => $request->class_id,
                'fees_id' => $request->fees_id,
                'amount' => $fees->amount,
                'receipt' => null
            ]));

        // Send activation email to student
        Mail::to($student->email)->send(new SubscriptionActivateInactiveMail([
            'status' => 'active',
            'student_name' => $student->student_name,
            'class_name' => $class ? $class->name : 'Your Class',
            'class_id' => $request->class_id,
            'subject_id' => null,
            'subscription_date' => now()->format('Y-m-d'),
            'expiry_date' => now()->addDays(30)->format('Y-m-d'),
        ]));

        return $this->sendResponse([], 'Payment verified and subscription activated successfully.');
    }

    // ===============================================================================================
    // PASSWORD RESET
    // ===============================================================================================

    public function sendOTP(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $student = Student::where('email', $request->email)->first();

        if (!$student) {
            return $this->sendError('Email not found!', [], 404);
        }

        $otp = rand(100000, 999999);
        PasswordReset::updateOrCreate(
            ['email' => $student->email],
            ['otp' => $otp, 'expires_at' => now()->addMinutes(10)]
        );

        Mail::raw("Your OTP is: {$otp}", function ($message) use ($student) {
            $message->to($student->email)->subject('Password Reset OTP');
        });

        return $this->sendResponse([], 'OTP sent to your email!');
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $record = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record || $record->expires_at->isPast()) {
            return $this->sendError('Invalid or expired OTP!', [], 400);
        }

        return $this->sendResponse([], 'OTP verified successfully.');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record || $record->expires_at->isPast()) {
            return $this->sendError('Invalid or expired OTP.', [], 400);
        }

        $student = Student::where('email', $request->email)->firstOrFail();
        $student->update(['password' => Hash::make($request->password)]);

        $record->delete();

        return $this->sendResponse([], 'Password reset successfully. Please login.');
    }

    // ===============================================================================================
    // FORMS & REQUESTS
    // ===============================================================================================

    public function contactUsSubmit(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string',
                'message' => 'required|string',
            ]);

            ContactUs::create($validated);

            Mail::to('team.schoolwala@gmail.com')->send(new EnquirySend($validated));
            Mail::to($validated['email'])->send(new EnquiryRecieved($validated));

            return $this->sendResponse([], 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            return $this->sendError('Something went wrong.', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get Student Support History
     */
    public function getSupportHistory(Request $request)
    {
        try {
            $student = $request->user();
            
            $history = ContactUs::where('email', $student->email)
                ->orderBy('created_at', 'desc')
                ->get();

            return $this->sendResponse($history, 'Support history retrieved successfully.');
        } catch (\Exception $e) {
            return $this->sendError('Something went wrong.', ['error' => $e->getMessage()], 500);
        }
    }
    public function waverRequestSubmit(Request $request)
    {
        try {
            $validated = $request->validate([
                'class_id' => 'required|exists:classes,id',
                'p_name' => 'required|string|max:255',
                'c_name' => 'required|string|max:255',
                'c_age' => 'required|integer',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:15',
                'address' => 'required|string',
            ]);

            WaverRequest::create($validated);
            Mail::to('team.schoolwala@gmail.com')->send(new WaiverReceived($validated));

            return $this->sendResponse([], 'Your waiver request has been submitted successfully!');
        } catch (\Exception $e) {
            return $this->sendError('Something went wrong.', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get Transaction History.
     */
    public function getTransactions(Request $request)
    {
        $student = $request->user();

        // Get transactions with class relationship
        $transactions = Transaction::with('class:id,name')
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->sendResponse([
            'transactions' => $transactions
        ], 'Transactions retrieved successfully.');
    }
}