<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ImportController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;


// Page Not Found
Route::get('/admin-page-not-found', [AdminController::class, 'adminPageErrorView'])->name('admin.page-error');



// Auth Routes Start =========================================================================================================================>
// Route::get('/admin-register', [AdminController::class, 'adminRegisterView'])->name('admin.admin-register');
// Route::post('/admin-register', [AdminController::class, 'adminRegister'])->name('admin.admin-register.store');

Route::get('/admin-login', [AdminController::class, 'adminLoginView'])->name('admin.admin-login');
Route::post('/admin-login', [AdminController::class, 'adminLogin'])->name('admin.admin-login.verify');

Route::get('/admin-forget-password', [AdminController::class, 'adminForgetPassView'])->name('admin.admin-forget-password');
Route::get('/admin-forget-verify-otp', [AdminController::class, 'adminForgetOtpVerifyView'])->name('admin.admin-forget-verify-otp');
// Auth Routes End ==========================================================================================================================>


// Admins Guard Routes Start =========================================================================================================================>
Route::prefix('admin')->group(function () {
    Route::middleware('auth:admin')->group(function () {

        // Dashboard Start =============================>
        Route::get('/admin-dashboard', [AdminController::class, 'adminDashboardView'])->name('admin.admin-dashboard');
        // Dashboard End ==============================>

        // Logout Start =============================>
        Route::get('/admin-logout', [AdminController::class, 'adminLogout'])->name('admin.admin-logout');
        // Logout End ==============================>

        // Admin Profile Routes Start =============================>
        Route::get('/admin-profile', [AdminController::class, 'adminProfileView'])->name('admin.admin-profile');
        Route::put('/admin-profile', [AdminController::class, 'adminProfileUpdate'])->name('admin.admin-profile-update');
        // Admin Profile Routes End ==============================>

        // Admin Referrals Routes Start ==========================>
        Route::get('/admin-referrals', [AdminController::class, 'adminReferralsView'])->name('admin.admin-referrals');
        Route::get('/admin-referrals/export', [AdminController::class, 'exportReferrals'])->name('admin.admin-referrals.export');
        // Admin Referrals Routes End ============================>


        // Course Related Routes Start =========================================================================================================================>
        Route::get('/admin-boards', [AdminController::class, 'adminBoardsView'])->name('admin.admin-boards');
        Route::post('/admin-boards', [AdminController::class, 'addBoard'])->name('admin.admin-boards.store');
        Route::put('/admin-boards/{id}', [AdminController::class, 'updateBoard'])->name('admin.admin-boards.update');
        Route::delete('/admin-boards/{id}', [AdminController::class, 'deleteBoard'])->name('admin.admin-boards.delete');


        Route::get('/admin-classes', [AdminController::class, 'adminClassesView'])->name('admin.admin-classes');
        Route::post('/admin-classes', [AdminController::class, 'addClass'])->name('admin.admin-classes.store');
        Route::put('/admin-class/{id}', [AdminController::class, 'updateClass'])->name('admin.admin-class.update');
        Route::delete('/admin-class/{id}', [AdminController::class, 'deleteClass'])->name('admin.admin-class.delete');


        Route::get('/admin-class-faqs', [AdminController::class, 'adminClassFaqsView'])->name('admin.admin-class-faqs');
        Route::post('/admin-class-faqs', [AdminController::class, 'addClassFaq'])->name('admin.admin-class-faqs.store');
        Route::put('/admin-class-faqs/{id}', [AdminController::class, 'updateClassFaq'])->name('admin.admin-class-faqs.update');
        Route::delete('/admin-class-faqs/{id}', [AdminController::class, 'deleteClassFaq'])->name('admin.admin-class-faqs.delete');


        Route::get('/admin-subjects', [AdminController::class, 'adminSubjectsView'])->name('admin.admin-subjects');
        Route::post('/admin-subjects', [AdminController::class, 'addSubject'])->name('admin.admin-subjects.store');
        Route::put('/admin-subjects/{id}', [AdminController::class, 'updateSubject'])->name('admin.admin-subjects.update');
        Route::delete('/admin-subjects/{id}', [AdminController::class, 'deleteSubject'])->name('admin.admin-subjects.delete');


        Route::get('/admin-chapters', [AdminController::class, 'adminChaptersView'])->name('admin.admin-chapters');
        // just for AJAX
        Route::get('/get-subjects/{class_id}', [AdminController::class, 'getSubjects'])->name('admin.get-subjects');
        Route::post('/admin-chapters', [AdminController::class, 'addChapter'])->name('admin.admin-chapters.store');
        Route::put('/admin-chapters/{id}', [AdminController::class, 'updateChapter'])->name('admin.admin-chapters.update');
        Route::delete('/admin-chapters/{id}', [AdminController::class, 'deleteChapter'])->name('admin.admin-chapters.delete');


        Route::get('/admin-videos', [AdminController::class, 'adminVideosView'])->name('admin.admin-videos');
        // just for AJAX
        Route::get('/get-chapters/{subjectId}', [AdminController::class, 'getChapters'])->name('admin.get-chapters');
        Route::post('/admin-videos', [AdminController::class, 'addVideo'])->name('admin.admin-videos.store');
        Route::post('/admin-videos/{id}', [AdminController::class, 'updateVideo'])->name('admin.admin-videos.update');
        Route::delete('/admin-videos/{id}', [AdminController::class, 'deleteVideo'])->name('admin.admin-videos.delete');

        // Practice Test
        Route::put('/admin-videos/{id}/practice-test', [AdminController::class, 'putPracticeTestOnVideoID'])->name('admin.admin-videos.practice-test.update');

        Route::get('/admin-video-feedbacks', [AdminController::class, 'adminVideoFeedbacksView'])->name('admin.admin-video-feedbacks');
        Route::put('/admin-video-feedbacks/edit/{id}', [AdminController::class, 'editVideoFeedback'])->name('admin.admin-video-feedbacks.edit');
        Route::delete('/admin-video-feedbacks/delete/{id}', [AdminController::class, 'deleteVideoFeedback'])->name('admin.admin-video-feedbacks.delete');
        
        // Video Importer
        Route::get('/admin-video-importer', [ImportController::class, 'index'])->name('admin.video-importer');
        Route::post('/admin-video-importer', [ImportController::class, 'import'])->name('admin.video-importer.store');
        // Course Related Routes End ==========================================================================================================================>





        // Front Page Routes Start =========================================================================================================================>
        Route::get('/admin-upload-faculty', [AdminController::class, 'adminUploadFacultyView'])->name('admin.admin-upload-faculties');
        Route::post('/admin-upload-faculty', [AdminController::class, 'adminAddFaculty'])->name('admin.admin-upload-faculties.store');
        Route::put('/admin-upload-faculty', [AdminController::class, 'adminEditFaculty'])->name('admin.admin-upload-faculties.update');
        Route::delete('/admin-upload-faculty/{id}', [AdminController::class, 'adminDeleteFaculty'])->name('admin.admin-upload-faculties.delete');


        Route::get('/admin-aboutus', [AdminController::class, 'adminAboutusView'])->name('admin.admin-aboutus');
        Route::post('/admin-aboutus', [AdminController::class, 'adminAddAboutus'])->name('admin.admin-aboutus.store');
        Route::put('/admin-aboutus', [AdminController::class, 'adminEditAboutus'])->name('admin.admin-aboutus.update');
        Route::delete('/admin-aboutus', [AdminController::class, 'adminDeleteAboutus'])->name('admin.admin-aboutus.delete');


        Route::get('/admin-story-tags', [AdminController::class, 'adminStoryTagsView'])->name('admin.admin-story-tags');
        Route::post('/admin-story-tags', [AdminController::class, 'adminAddStoryTags'])->name('admin.admin-story-tags.store');
        Route::put('/admin-story-tags/edit/{id}', [AdminController::class, 'adminEditStoryTags'])->name('admin.admin-story-tags.update');
        Route::delete('/admin-story-tags/{id}', [AdminController::class, 'adminDeleteStoryTags'])->name('admin.admin-story-tags.delete');


        Route::get('/admin-stories', [AdminController::class, 'adminStoriesView'])->name('admin.admin-stories');
        Route::post('/admin-stories', [AdminController::class, 'adminAddStory'])->name('admin.admin-stories.store');
        Route::put('/admin-stories/{id}', [AdminController::class, 'adminEditStory'])->name('admin.admin-stories.update');
        Route::delete('/admin-stories/{id}', [AdminController::class, 'adminDeleteStory'])->name('admin.admin-stories.delete');



        Route::get('/admin-faq', [AdminController::class, 'adminFaqView'])->name('admin.admin-faq');
        Route::post('/admin-faq', [AdminController::class, 'adminAddFaq'])->name('admin.admin-faq.store');
        Route::put('/admin-faq/{id}', [AdminController::class, 'adminEditFaq'])->name('admin.admin-faq.update');
        Route::delete('/admin-faq/{id}', [AdminController::class, 'adminDeleteFaq'])->name('admin.admin-faq.delete');
        // Front Page Routes End ==========================================================================================================================>






        // Students Related Route Start =========================================================================================================================>
        Route::get('/admin-students', [AdminController::class, 'adminStudentsView'])->name('admin.admin-students');
        Route::post('/admin-students', [AdminController::class, 'adminAddStudent'])->name('admin.admin-students.add');
        Route::put('/admin-students/edit/{id}', [AdminController::class, 'adminEditStudent'])->name('admin.admin-students.edit');
        Route::delete('/admin-students/delete/{id}', [AdminController::class, 'adminDeleteStudent'])->name('admin.admin-students.delete');
        Route::post('/admin-students/type-waiver/{id}', [AdminController::class, 'adminStudentTypeChangeIntoWaiver'])->name('admin.admin-students.type-waiver');
        Route::post('/admin-students/type-regular/{id}', [AdminController::class, 'adminStudentTypeChangeIntoRegular'])->name('admin.admin-students.type-regular');


        Route::get('/admin-tuition-fees', [AdminController::class, 'adminTuitionFeesView'])->name('admin.admin-tuition-fees');
        Route::post('/admin-tuition-fees', [AdminController::class, 'adminTuitionFeesAdd'])->name('admin.admin-tuition-fees.add');
        Route::put('/admin-tuition-fees/{id}', [AdminController::class, 'adminTuitionFeesUpdate'])->name('admin.admin-tuition-fees.edit');
        Route::delete('/admin-tuition-fees/{id}', [AdminController::class, 'adminTuitionFeesDelete'])->name('admin.admin-tuition-fees.delete');

        Route::get('/admin-fees-report', [AdminController::class, 'adminFeesReportView'])->name('admin.admin-fees-report');
        Route::post('/admin/fees/accept/{id}', [AdminController::class, 'acceptFees'])->name('admin.accept-fees');
        Route::post('/admin/fees/reject/{id}', [AdminController::class, 'rejectFees'])->name('admin.reject-fees');
        Route::get('/admin/fees-report/export', [AdminController::class, 'exportFeesReport'])->name('admin.export-fees-report');

        Route::get('/admin-payments', [AdminController::class, 'adminPaymentsView'])->name('admin.admin-payments');
        Route::get('/admin/payments', fn() => redirect()->route('admin.admin-payments'));
        Route::get('/admin-payments/export', [AdminController::class, 'exportPayments'])->name('admin.export-payments');

        Route::get('/admin-students/{id}/payments', [AdminController::class, 'adminStudentPaymentsView'])->name('admin.admin-student.payments');
        Route::get('/admin-students/{id}/payments/export', [AdminController::class, 'exportStudentPayments'])->name('admin.admin-student.payments.export');
        // Students Related Route End ==========================================================================================================================>



        // Waver Routes Start =========================================================================================================================>
        Route::get('/admin-waver-profiles', [AdminController::class, 'adminWaverProfilesView'])->name('admin.admin-waver-profiles');
        Route::get('/admin-wavers-request', [AdminController::class, 'adminWaverRequestView'])->name('admin.admin-wavers-request');
        Route::delete('/admin-wavers-request/delete/{id}', [AdminController::class, 'adminWaverRequestDelete'])->name('admin.admin-wavers-request.delete');

        // waiver mail back routes
        Route::get('/admin-waiver-mail-back/{id}', [AdminController::class, 'adminWaiverMailBack'])->name('admin.admin-waiver-mail-back');
        Route::post('/admin-waiver-accept/{id}', [AdminController::class, 'adminWaiverAccept'])->name('admin.waiver.accept');
        Route::post('/admin-waiver-reject/{id}', [AdminController::class, 'adminWaiverReject'])->name('admin.waiver.reject');




        // Waver Routes End ==========================================================================================================================>


        // Enquiry Routes Start =========================================================================================================================>
        Route::get('/admin-enquiry', [AdminController::class, 'adminEnquiryView'])->name('admin.admin-enquiry');
        Route::put('/admin-enquiry/reply/{id}', [AdminController::class, 'adminEnquiryReply'])->name('admin.admin-enquiry.reply');
        Route::delete('/admin-enquiry/delete/{id}', [AdminController::class, 'adminEnquiryDelete'])->name('admin.admin-enquiry.delete');
        // Enquiry Routes End ==========================================================================================================================>


        // Fees Collection Routes Start =========================================================================================================================>



        // Blogs Routes Start =========================================================================================================================>
        Route::get('/admin-blogs', [AdminController::class, 'adminBlogsView'])->name('admin.admin-blogs');
        Route::post('/admin-blogs', [AdminController::class, 'adminAddBlog'])->name('admin.admin-blogs.store');
        Route::put('/admin-blogs/{id}', [AdminController::class, 'adminEditBlog'])->name('admin.admin-blogs.update');
        Route::delete('/admin-blogs/{id}', [AdminController::class, 'adminDeleteBlog'])->name('admin.admin-blogs.delete');
        // Blogs Routes End ==========================================================================================================================>

        // Executive Partners (EP) Routes Start ========================================================================================>
        Route::get('/admin-executive-partners', [AdminController::class, 'adminExecutivePartnersView'])->name('admin.admin-executive-partners');
        Route::post('/admin-executive-partners', [AdminController::class, 'adminAddExecutivePartner'])->name('admin.admin-executive-partners.store');
        Route::put('/admin-executive-partner/{id}', [AdminController::class, 'adminEditExecutivePartner'])->name('admin.admin-executive-partner.update');
        Route::delete('/admin-executive-partner/{id}', [AdminController::class, 'adminDeleteExecutivePartner'])->name('admin.admin-executive-partner.delete');
        Route::patch('/admin-executive-partner/toggle-status/{id}', [AdminController::class, 'adminToggleExecutivePartnerStatus'])->name('admin.admin-executive-partner.toggle-status');
        // Executive Partners (EP) Routes End ==========================================================================================>

        // Ground Partners (GP) Routes Start ===========================================================================================>
        Route::get('/admin-ground-partners', [AdminController::class, 'adminGroundPartnersView'])->name('admin.admin-ground-partners');
        Route::get('/admin-ground-partner/{id}/view', [AdminController::class, 'adminViewGroundPartner'])->name('admin.admin-ground-partner.view');
        Route::post('/admin-ground-partners', [AdminController::class, 'adminAddGroundPartner'])->name('admin.admin-ground-partners.store');
        Route::put('/admin-ground-partner/{id}', [AdminController::class, 'adminEditGroundPartner'])->name('admin.admin-ground-partner.update');
        Route::delete('/admin-ground-partner/{id}', [AdminController::class, 'adminDeleteGroundPartner'])->name('admin.admin-ground-partner.delete');
        Route::patch('/admin-ground-partner/toggle-status/{id}', [AdminController::class, 'adminToggleGroundPartnerStatus'])->name('admin.admin-ground-partner.toggle-status');
        // Ground Partners (GP) Routes End ============================================================================================>

        // App Banners (Ads) Routes Start =============================================================================================>
        Route::get('/admin-banners', [AdminController::class, 'adminBannersView'])->name('admin.admin-banners');
        Route::post('/admin-banners', [AdminController::class, 'addAppBanner'])->name('admin.admin-banners.store');
        Route::put('/admin-banners/{id}', [AdminController::class, 'updateAppBanner'])->name('admin.admin-banners.update');
        Route::delete('/admin-banners/{id}', [AdminController::class, 'deleteAppBanner'])->name('admin.admin-banners.delete');
        // App Banners (Ads) Routes End ===============================================================================================>

    });
});
// Admins Guard Routes End ==========================================================================================================================>




// SEO Routes Start =========================================================================================================================>
Route::get('/admin-seo-home-page', [AdminController::class, 'adminSeoHomePageView'])->name('admin.admin-seo-home-page');
Route::get('/admin-seo-school-tuition', [AdminController::class, 'adminSeoSchoolTuitionView'])->name('admin.admin-seo-school-tuition');
Route::get('/admin-seo-my-class', [AdminController::class, 'adminSeoMyClassView'])->name('admin.admin-seo-my-class');
Route::get('/admin-seo-contact', [AdminController::class, 'adminSeoContactView'])->name('admin.admin-seo-contact');
Route::get('/admin-seo-aboutus', [AdminController::class, 'adminSeoAboutusView'])->name('admin.admin-seo-aboutus');
Route::get('/admin-seo-privacy-policy', [AdminController::class, 'adminSeoPrivacyPolicyView'])->name('admin.admin-seo-privacy-policy');
// SEO Routes End ==========================================================================================================================>
