<?php

use App\Http\Controllers\student\BlogController;
use App\Http\Controllers\student\StudentController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;



Route::get('/student-login', [StudentController::class, 'LoginView'])->name('student.student-login');
Route::post('/student-login', [StudentController::class, 'login'])->name('student.student-login.verify');

// Forget password flow
Route::get('/forget-password', [StudentController::class, 'forgetPassView'])->name('student.forget-pass-view');
Route::post('/forget-password', [StudentController::class, 'sendOTP'])->name('student.send-otp');

Route::get('/verify-otp', [StudentController::class, 'verifyOTPView'])->name('student.verify-otp-view');
Route::post('/verify-otp', [StudentController::class, 'verifyOTP'])->name('student.verify-otp');

Route::get('/update-password', [StudentController::class, 'updatePassView'])->name('student.update-pass-view');
Route::post('/update-password', [StudentController::class, 'updatePassword'])->name('student.update-password');
// Forget password flow


Route::get('/student-register', [StudentController::class, 'registerView'])->name('student.student-register');
Route::post('/student-register', [StudentController::class, 'register'])->name('student.student-register.store');

// School Tuition Page
Route::get('/school-tuitions', [StudentController::class, 'schoolTuitionView'])->name('student.school-tuitions');
Route::get('/get-class-curriculum/{classId}', [StudentController::class, 'getClassCurriculum']);


// Contact Us Page
Route::get('/contact', [StudentController::class, 'contactUsView'])->name('student.contact-us');
Route::post('/contact', [StudentController::class, 'contactUsSubmit'])->name('student.contact.submit');
Route::post('/contact/waiver', [StudentController::class, 'waverRequestSubmit'])->name('student.waiver.submit');

// About Us Page
Route::get('/about-us', [StudentController::class, 'aboutUsView'])->name('student.about.view');

// Privacy Policy Page
Route::get('/privacy-policy', [StudentController::class, 'privacyPolicyView'])->name('student.privacy.view');

// Terms & Conditions Page
Route::get('/terms-and-conditions', [StudentController::class, 'termsAndConditionsView'])->name('student.terms-and-conditions.view');

// Refund Policy Page
Route::get('/refund-policy', [StudentController::class, 'refundPolicyView'])->name('student.refund-policy.view');

// Blogs Page
Route::get('/blogs', [BlogController::class, 'index'])->name('student.blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('student.blog.show');


// Student Guard Routes Start =========================================================================================================================>
Route::prefix('student')->group(function () {
    Route::middleware('auth:student')->group(function () {


        Route::get('/student-dashboard', [StudentController::class, 'studentDashboardView'])->name('student.student-dashboard');
        Route::get('/student-logout', [StudentController::class, 'logout'])->name('student.student-logout');


        // Home Page
        Route::get('/', [StudentController::class, 'homeView'])->name('student.home');

        // Contact Us Page
        Route::get('/contact', [StudentController::class, 'contactUsView'])->name('student.contact-us.view');
        Route::post('/contact', [StudentController::class, 'contactUsSubmit'])->name('student.contact-us.submit');
        Route::post('/contact/waiver', [StudentController::class, 'waverRequestSubmit'])->name('student.waiver-student.submit');

        // About Us Page
        Route::get('/about-us', [StudentController::class, 'aboutUsView'])->name('student.about-us.view');

        // Privacy Policy Page
        Route::get('/privacy-policy', [StudentController::class, 'privacyPolicyView'])->name('student.privacy-policy.view');

        // Terms & Conditions Page
        Route::get('/terms-and-conditions', [StudentController::class, 'termsAndConditionsView'])->name('student.terms-and-conditions.auth.view');

        // Refund Policy Page
        Route::get('/refund-policy', [StudentController::class, 'refundPolicyView'])->name('student.refund-policy.auth.view');



        // Profile View
        Route::get('/student-profile', [StudentController::class, 'studentProfileView'])->name('student.student-profile');
        Route::get('/my-profile-update', [StudentController::class, 'studentProfileUpdateView'])->name('student.student-profile.update.view');
        Route::post('/my-profile/image/update', [StudentController::class, 'studentProfileImageOrIconUpdate'])->name('student.profile-image.update');
        Route::post('/my-profile-update', [StudentController::class, 'studentProfileNameUpdate'])->name('student.profile-name.update');
        Route::post('/my-profile-update/interest/{studentId}', [StudentController::class, 'studentProfileInterestUpdate'])->name('student.profile-interest.update');
        Route::post('/my-profile-update/password', [StudentController::class, 'studentProfilePasswordUpdate'])->name('student.profile-password.update');
        Route::post('/promote-class', [StudentController::class, 'promoteClass'])->name('student.promote-class');
        Route::post('/switch-class/{historyId}', [StudentController::class, 'switchClass'])->name('student.switch-class');


        // School Tuition Page
        Route::get('/school-tuitions', [StudentController::class, 'schoolTuitionView'])->name('student.school-tuitions.view');


        // My Class Page
        Route::get('/my-class', [StudentController::class, 'myClassView'])->name('student.my-class');

        // My Class Content
        Route::get('/my-class-content/{classId}/{subjectId}', [StudentController::class, 'myClassContent'])->name('student.my-class-content');
        Route::get('/my-payment/{classId}/{subjectId}', [StudentController::class, 'myPayment'])->name('student.my-payment');
        // Add this to your routes
        Route::post('/my-payment/store-payment', [StudentController::class, 'storePayment'])->name('student.store-payment');
        Route::post('/my-payment/razorpay-callback', [StudentController::class, 'razorpayCallback'])->name('student.razorpay-callback');

        // My Chapter Videos
        Route::get('/my-chapter-videos/{classId}/{subjectId}/{chapterId}', [StudentController::class, 'myChapterVideos'])->name('student.my-chapter-videos');

        // My Video Play
        Route::get('/my-video-play/{classId}/{subjectId}/{chapterId}/{videoId}', [StudentController::class, 'myVideoPlay'])->name('student.my-video-play');
        Route::post('/my-video-play', [StudentController::class, 'myVideoPlayFeedbackSubmit'])->name('student.my-video-play.submit');
        Route::post('/my-video-play/like', [StudentController::class, 'myVideoLikesSubmit'])->name('student.my-video-play.like.submit');



        // My Video Practice Test
        Route::get('/my-video-practice-test/{classId}/{subjectId}/{chapterId}/{videoId}', [StudentController::class, 'myVideoPracticeTest'])->name('student.my-video-practice-test');
        Route::post('/my-video-practice-test/submit/{studentId}/{videoId}', [StudentController::class, 'myVideoPracticeTestSubmit'])->name('student.myVideoPracticeTest.submit');
        Route::get('/my-video-practice-test-result/{classId}/{subjectId}/{chapterId}/{videoId}', [StudentController::class, 'myVideoPracticeTestResult'])->name('student.my-video-practice-test.result');
    });
});
// Admins Guard Routes End ==========================================================================================================================>