<?php

namespace App\Http\Controllers\application;

use App\Http\Controllers\application\AppController as AppController;
use App\Models\Student;
use App\Models\GroundPartner;
use App\Models\GpReferral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends AppController
{
    /**
     * Register a new student.
     */
    public function register(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'student_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'mobile' => 'required|string|max:15',
            'age' => 'required|max:3',
            'password' => 'required|string|min:6',
            'gp_code' => 'nullable|string|max:100',
        ]);

        // Validate GP Code if provided
        $gpId = null;
        $gpFreeTrialEndDate = null;
        if ($request->filled('gp_code')) {
            $code = trim($request->gp_code);
            $groundPartner = GroundPartner::where('code', $code)->where('status', 'Active')->first();

            if (!$groundPartner) {
                return $this->sendError('Invalid Ground Partner Code.', ['gp_code' => ['Invalid Ground Partner Code. Please enter a valid active code or leave it blank.']], 422);
            }

            $gpId = $groundPartner->id;
            if ($groundPartner->free_flag && (int) $groundPartner->no_of_free_days > 0) {
                $gpFreeTrialEndDate = now()->addDays((int) $groundPartner->no_of_free_days)->endOfDay();
            }
        }

        // ----- AUTO GENERATE STUDENT ID -----
        $year   = date('y'); // last 2 digits of year
        $prefix = "SW";

        // Auto generate student ID
        $studentId = Student::generateStudentId($request->class_id);

        $student = Student::create([
            'class_id' => $request->class_id,
            'gp_id' => $gpId,
            'gp_free_trial_end_date' => $gpFreeTrialEndDate,
            'student_id' => $studentId, // Use generated ID
            'student_name' => $request->student_name,
            'parent_name' => $request->parent_name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'age' => $request->age,
            'password' => Hash::make($request->password),
        ]);

        // If registered with GP, log referral
        if ($gpId) {
            GpReferral::create([
                'gp_id'          => $gpId,
                'student_id'     => $student->id,
                'payment_id'     => null,
                'amount'         => null,
                'payment_status' => 'unpaid',
                'date'           => now()->toDateString(),
            ]);
        }

        // Send Registration Email
        try {
            \Illuminate\Support\Facades\Mail::to($student->email)->send(new \App\Mail\Registration($student));
        } catch (\Exception $e) {
            // Log error or ignore if mail fails, but don't stop registration flow
        }

        $token = $student->createToken('auth_token')->plainTextToken;
        $student->load('classes.board', 'groundPartner');
        $hasGpFreeTrial = $student->hasActiveGpFreeAccess();
        $gpFreeTrialEndDate = $student->gp_free_trial_end_date
            ? $student->gp_free_trial_end_date->format('d M Y')
            : null;

        return $this->sendResponse([
            'student' => $student,
            'token' => $token,
            'token_type' => 'Bearer',
            'has_gp_free_trial' => $hasGpFreeTrial,
            'gp_free_trial_end_date' => $gpFreeTrialEndDate,
        ], 'Student registered successfully.');
    }

    /**
     * Login student and create token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $student = Student::where('email', $request->email)->first();

        if (!$student || !Hash::check($request->password, $student->password)) {
            return $this->sendError('Unauthorized', ['error' => 'Invalid credentials'], 401);
        }

        $token = $student->createToken('auth_token')->plainTextToken;
        $student->load('classes.board', 'groundPartner');
        $hasGpFreeTrial = $student->hasActiveGpFreeAccess();
        $gpFreeTrialEndDate = $student->gp_free_trial_end_date
            ? $student->gp_free_trial_end_date->format('d M Y')
            : null;

        return $this->sendResponse([
            'student' => $student,
            'token' => $token,
            'token_type' => 'Bearer',
            'has_gp_free_trial' => $hasGpFreeTrial,
            'gp_free_trial_end_date' => $gpFreeTrialEndDate,
        ], 'Student logged in successfully.');
    }

    /**
     * Logout user (revoke the token).
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sendResponse([], 'User logged out successfully.');
    }

    /**
     * Get the authenticated user.
     */
    public function user(Request $request)
    {
        return $this->sendResponse($request->user(), 'User retrieved successfully.');
    }
}
