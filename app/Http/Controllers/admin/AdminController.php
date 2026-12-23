<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Mail\SubscriptionActivateInactiveMail;
use App\Mail\WaiverAcceptMail;
use App\Mail\WaiverMailBack;
use App\Mail\WaiverRejectMail;
use App\Models\AboutUs;
use App\Models\Admin;
use App\Models\AppBanner;
use App\Models\Blog;
use App\Models\Board;
use App\Models\Chapter;
use App\Models\Classes;
use App\Models\ClassFAQ;
use App\Models\ContactUs;
use App\Models\Faculty;
use App\Models\FAQ;
use App\Models\Feedback;
use App\Models\Fees;
use App\Models\Story;
use App\Models\StoryTag;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Subscribers;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use App\Models\WaverRequest;
use App\Models\Referral;
use App\Models\ExecutivePartner;
use App\Models\GroundPartner;
use App\Models\GpReferral;
use App\Exports\ReferralsExport;
use App\Exports\PaymentsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{

    // Auth Start =========================================================================================================================>
    public function adminRegisterView()
    {

        return view('admin.admin-register');
    }

    public function adminRegister(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ], [

            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password and confirm password do not match.',
        ]);

        Admin::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
        ]);

        return redirect()->route('admin.admin-login')->with('success', 'Registration successful, please login.');
    }

    public function adminLoginView()
    {

        return view('admin.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email or Username is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        // Try login with email
        if (Auth::guard('admin')->attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            return redirect()->route('admin.admin-dashboard')->with('success', 'Login successful!');
        }


        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput();
    }

    public function adminLogout(Request $request)
    {

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.admin-login')->with('success', 'Logout successful!');
    }

    public function adminProfileView()
    {

        return view('admin.admin-profile');
    }

    public function adminProfileUpdate(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if (!empty($request->password)) {
            $updateData['password'] = Hash::make($request->password);
        }

        $admin->update($updateData);

        return redirect()->route('admin.admin-profile')->with('success', 'Profile updated successfully!');
    }

    public function adminForgetPassView()
    {

        return view('admin.admin-forget-password');
    }
    public function adminForgetOtpVerifyView()
    {

        return view('admin.admin-forget-verify-otp');
    }

    public function adminPageErrorView()
    {

        return view('admin.page-error');
    }
    // Auth End ===========================================================================================================================>


    // Dashboard Start =========================================================================================================================>
    public function adminDashboardView(Request $request)
    {
        $selectedYear = (int) $request->input('year', date('Y'));
        $selectedMonth = $request->input('month'); // null for all months or 1-12

        $currentYear = (int) date('Y');
        $availableYears = range(max(2023, $currentYear - 4), $currentYear + 1);

        $monthsList = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];

        // Overall KPAs
        $kpas = [
            'students' => Student::count(),
            'regular_students' => Student::where('type', 'regular')->count(),
            'waiver_students' => Student::where('type', 'waiver')->count(),
            'classes' => Classes::count(),
            'subjects' => Subject::count(),
            'videos' => Video::count(),
            'subscribers' => Subscribers::count(),
            'active_subscribers' => Subscribers::where('status', 'active')->count(),
            'pending_subscribers' => Subscribers::where('status', 'pending')->count(),
            'faculties' => Faculty::count(),
            'waiver_requests' => WaverRequest::count(),
            'waiver_pending' => WaverRequest::where('status', 'pending')->count(),
            'waiver_accepted' => WaverRequest::where('status', 'accepted')->count(),
            'waiver_rejected' => WaverRequest::where('status', 'rejected')->count(),
            'blogs' => Blog::count(),
            'referrals' => Referral::count(),
            'contacts' => ContactUs::count(),
            'users' => User::count(),
        ];

        // Filtered Revenue Query
        $revenueQuery = Transaction::where('status', 'success')
            ->whereYear('created_at', $selectedYear);

        $studentsQuery = Student::whereYear('created_at', $selectedYear);
        $waiverQuery = WaverRequest::whereYear('created_at', $selectedYear);

        if ($selectedMonth && $selectedMonth >= 1 && $selectedMonth <= 12) {
            $revenueQuery->whereMonth('created_at', $selectedMonth);
            $studentsQuery->whereMonth('created_at', $selectedMonth);
            $waiverQuery->whereMonth('created_at', $selectedMonth);
        }

        $periodRevenue = (float) $revenueQuery->sum('amount');
        $periodTransactionsCount = $revenueQuery->count();
        $totalAllTimeRevenue = (float) Transaction::where('status', 'success')->sum('amount');
        $periodNewStudents = $studentsQuery->count();
        $periodWaiverRequests = $waiverQuery->count();

        // Chart 1: Revenue Timeline (Monthly or Daily) & Transactions Count & Student Registration breakdown
        $chartCategories = [];
        $revenueSeriesData = [];
        $transactionSeriesData = [];
        $regularStudentSeriesData = [];
        $waiverStudentSeriesData = [];

        if ($selectedMonth && $selectedMonth >= 1 && $selectedMonth <= 12) {
            // Daily breakdown for the selected month
            $daysInMonth = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dateStr = sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $day);
                $chartCategories[] = date('d M', strtotime($dateStr));

                $dayRevenue = Transaction::where('status', 'success')
                    ->whereDate('created_at', $dateStr)
                    ->sum('amount');
                $revenueSeriesData[] = (float) $dayRevenue;

                $dayTx = Transaction::where('status', 'success')
                    ->whereDate('created_at', $dateStr)
                    ->count();
                $transactionSeriesData[] = (int) $dayTx;

                $dayRegular = Student::where('type', 'regular')
                    ->whereDate('created_at', $dateStr)
                    ->count();
                $regularStudentSeriesData[] = (int) $dayRegular;

                $dayWaiver = Student::where('type', 'waiver')
                    ->whereDate('created_at', $dateStr)
                    ->count();
                $waiverStudentSeriesData[] = (int) $dayWaiver;
            }
        } else {
            // 12 Months breakdown for the selected year
            for ($m = 1; $m <= 12; $m++) {
                $chartCategories[] = substr($monthsList[$m], 0, 3);

                $monthRevenue = Transaction::where('status', 'success')
                    ->whereYear('created_at', $selectedYear)
                    ->whereMonth('created_at', $m)
                    ->sum('amount');
                $revenueSeriesData[] = (float) $monthRevenue;

                $monthTx = Transaction::where('status', 'success')
                    ->whereYear('created_at', $selectedYear)
                    ->whereMonth('created_at', $m)
                    ->count();
                $transactionSeriesData[] = (int) $monthTx;

                $monthRegular = Student::where('type', 'regular')
                    ->whereYear('created_at', $selectedYear)
                    ->whereMonth('created_at', $m)
                    ->count();
                $regularStudentSeriesData[] = (int) $monthRegular;

                $monthWaiver = Student::where('type', 'waiver')
                    ->whereYear('created_at', $selectedYear)
                    ->whereMonth('created_at', $m)
                    ->count();
                $waiverStudentSeriesData[] = (int) $monthWaiver;
            }
        }

        // Chart 2: Students distribution by Class (Donut) & Revenue by Class
        $classes = Classes::withCount(['students'])->get();
        $classDistributionLabels = [];
        $classDistributionSeries = [];
        $classRevenueLabels = [];
        $classRevenueSeries = [];

        foreach ($classes as $c) {
            $classDistributionLabels[] = $c->name;
            $classDistributionSeries[] = (int) $c->students_count;

            $cRevenue = Transaction::where('status', 'success')
                ->where('class_id', $c->id)
                ->when($selectedYear, fn($q) => $q->whereYear('created_at', $selectedYear))
                ->when($selectedMonth, fn($q) => $q->whereMonth('created_at', $selectedMonth))
                ->sum('amount');
            $classRevenueLabels[] = $c->name;
            $classRevenueSeries[] = (float) $cRevenue;
        }

        // Chart 3: Subscription Statuses
        $subscriptionStatuses = [
            'Active Regular' => Subscribers::where('status', 'active')->whereNotNull('expiry_date')->count(),
            'Active Waiver' => Student::where('type', 'waiver')->count(),
            'Pending Payment' => Subscribers::where('status', 'pending')->count(),
            'Inactive' => Subscribers::where('status', 'inactive')->count(),
        ];

        // Recent Transactions
        $recentTransactions = Transaction::with(['student', 'class'])
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        // Recent Waiver Requests
        $recentWaiverRequests = WaverRequest::with('class')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Recent Registered Students
        $recentStudents = Student::with('classes')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        return view('admin.admin-dashboard', compact(
            'kpas',
            'selectedYear',
            'selectedMonth',
            'availableYears',
            'monthsList',
            'periodRevenue',
            'periodTransactionsCount',
            'totalAllTimeRevenue',
            'periodNewStudents',
            'periodWaiverRequests',
            'chartCategories',
            'revenueSeriesData',
            'transactionSeriesData',
            'regularStudentSeriesData',
            'waiverStudentSeriesData',
            'classDistributionLabels',
            'classDistributionSeries',
            'classRevenueLabels',
            'classRevenueSeries',
            'subscriptionStatuses',
            'recentTransactions',
            'recentWaiverRequests',
            'recentStudents'
        ));
    }
    // Dashboard End ==========================================================================================================================>


    // SEO Start =========================================================================================================================>
    public function adminSeoHomePageView()
    {

        return view('admin.admin-seo-home-page');
    }

    public function adminSeoSchoolTuitionView()
    {

        return view('admin.admin-seo-school-tuition');
    }

    public function adminSeoMyClassView()
    {

        return view('admin.admin-seo-my-class');
    }

    public function adminSeoContactView()
    {

        return view('admin.admin-seo-contact');
    }

    public function adminSeoAboutusView()
    {

        return view('admin.admin-seo-aboutus');
    }

    public function adminSeoPrivacyPolicyView()
    {

        return view('admin.admin-seo-privacy-policy');
    }

    // SEO End ==========================================================================================================================>

    // Front Page Start =========================================================================================================================>
    public function adminUploadFacultyView()
    {

        $classes = Classes::all();
        $faculties = Faculty::all();

        return view('admin.admin-upload-faculties', compact('classes', 'faculties'));
    }

    public function adminAddFaculty(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:faculties,email',
            'mobile' => 'required|string|max:15',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'about_fac' => 'nullable|string',
            'assigned_classes' => 'required|array',
            'assigned_classes.*' => 'exists:classes,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validation failed. Please check the form.');
        }

        try {

            $month = date('m');
            $year = date('y');
            $prefix = "{$month}{$year}-SW-FAC-";


            $lastFaculty = Faculty::where('fac_id', 'like', "{$prefix}%")
                ->orderBy('id', 'desc')
                ->first();

            if ($lastFaculty) {
                $lastNumber = (int) Str::afterLast($lastFaculty->fac_id, '-');
                $nextNumber = str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
            } else {
                $nextNumber = '01';
            }

            $facId = $prefix . $nextNumber;


            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('faculties', 'public');
            }

            Faculty::create([
                'fac_id' => $facId,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'about_fac' => $request->about_fac,
                'image' => $imagePath,
                'assigned_classes' => $request->assigned_classes,
            ]);

            return redirect()->back()->with('success', 'Faculty added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditFaculty(Request $request)
    {
        $request->validate([
            'fac_id' => 'exists:faculties,id',
            'name' => 'string|max:255',
            'email' => 'email|max:255',
            'mobile' => 'string|max:20',
            'assigned_classes' => 'nullable|array',
            'assigned_classes.*' => 'exists:classes,id',
            'about_fac' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        try {
            $faculty = Faculty::findOrFail($request->fac_id);

            $faculty->name = $request->name;
            $faculty->email = $request->email;
            $faculty->mobile = $request->mobile;
            $faculty->about_fac = $request->about_fac;
            $faculty->assigned_classes = $request->assigned_classes ?? [];

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('faculties', 'public');
                $faculty->image = $imagePath;
            }


            $faculty->save();

            return back()->with('success', 'Faculty updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function adminDeleteFaculty($id)
    {

        try {
            $faculty = Faculty::findOrFail($id);
            $faculty->delete();
            return back()->with('success', 'Faculty deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }






    public function adminAboutusView()
    {

        $aboutus = AboutUs::first();

        return view('admin.admin-aboutus', compact('aboutus'));
    }

    public function adminAddAboutus(Request $request)
    {

        try {
            $request->validate([
                'happy_kids' => 'required|string',
                'fun_lessons' => 'required|string',
                'satisfaction' => 'required|string',
                'cm_email' => 'required|email',
                'cm_mobile' => 'required|string',
                'cm_address' => 'required|string',
                'our_story' => 'required|string',
                'our_vision' => 'required|string',
                'bold_message' => 'required|string',
            ]);

            AboutUs::create([
                'happy_kids' => $request->happy_kids,
                'fun_lessons' => $request->fun_lessons,
                'satisfaction' => $request->satisfaction,
                'cm_email' => $request->cm_email,
                'cm_mobile' => $request->cm_mobile,
                'cm_address' => $request->cm_address,
                'our_story' => $request->our_story,
                'our_vision' => $request->our_vision,
                'bold_message' => $request->bold_message,
            ]);

            return redirect()->back()->with('success', 'About Us added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditAboutus(Request $request)
    {

        $request->validate([
            'happy_kids' => 'required|string',
            'fun_lessons' => 'required|string',
            'satisfaction' => 'required|string',
            'cm_email' => 'required|email',
            'cm_mobile' => 'required|string',
            'cm_address' => 'required|string',
            'our_story' => 'required|string',
            'our_vision' => 'required|string',
            'bold_message' => 'required|string',
        ]);

        try {
            $aboutus = AboutUs::first();
            $aboutus->happy_kids = $request->happy_kids;
            $aboutus->fun_lessons = $request->fun_lessons;
            $aboutus->satisfaction = $request->satisfaction;
            $aboutus->cm_email = $request->cm_email;
            $aboutus->cm_mobile = $request->cm_mobile;
            $aboutus->cm_address = $request->cm_address;
            $aboutus->our_story = $request->our_story;
            $aboutus->our_vision = $request->our_vision;
            $aboutus->bold_message = $request->bold_message;
            $aboutus->save();

            return redirect()->back()->with('success', 'About Us updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteAboutus(Request $request)
    {

        try {
            $aboutus = AboutUs::findOrFail($request->id);
            $aboutus->delete();
            return redirect()->back()->with('success', 'About Us deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }






    public function adminStoryTagsView()
    {
        $tags = StoryTag::all();

        return view('admin.admin-story-tags', compact('tags'));
    }

    public function adminAddStoryTags(Request $request)
    {
        // Implementation for adding story tags
        try {
            $request->validate([
                'tag_name' => 'required|string|max:255|unique:story_tags,tag_name',
            ]);

            $tag = new StoryTag();
            $tag->tag_name = $request->tag_name;
            $tag->slug = Str::slug($request->tag_name);
            $tag->save();

            return redirect()->route('admin.admin-story-tags')
                ->with('success', 'Story Tag created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-story-tags')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditStoryTags(Request $request)
    {
        $request->validate([
            'tag_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('story_tags', 'tag_name')->ignore($request->id),
            ],
        ]);

        try {
            $tag = StoryTag::findOrFail($request->id);
            $tag->tag_name = $request->tag_name;
            $tag->slug = Str::slug($request->tag_name);
            $tag->save();

            return redirect()->route('admin.admin-story-tags')
                ->with('success', 'Story Tag updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-story-tags')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteStoryTags(Request $request)
    {
        // Implementation for deleting story tags
        try {
            $tag = StoryTag::findOrFail($request->id);
            $tag->delete();
            return redirect()->route('admin.admin-story-tags')
                ->with('success', 'Story Tag deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-story-tags')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }






    public function adminStoriesView()
    {
        $classes = Classes::all();
        $tags = StoryTag::all();
        $stories = Story::with('class', 'storyTag')->get();

        return view('admin.admin-stories', compact('classes', 'tags', 'stories'));
    }

    public function adminAddStory(Request $request)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'story_tag_id' => 'required|exists:story_tags,id',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'name' => 'required|string',
                'feedback' => 'required|string',
            ]);

            $story = new Story();
            $story->class_id = $request->class_id;
            $story->story_tag_id = $request->story_tag_id;
            $story->name = $request->name;
            $story->feedback = $request->feedback;

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('stories', 'public');

                $story->image = $imagePath;
            }


            $story->save();

            return redirect()->route('admin.admin-stories')
                ->with('success', 'Story created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-stories')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }


    public function adminEditStory(Request $request, $id)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'story_tag_id' => 'required|exists:story_tags,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'name' => 'required|string',
                'feedback' => 'required|string',
            ]);

            $story = Story::findOrFail($id);

            $story->class_id = $request->class_id;
            $story->story_tag_id = $request->story_tag_id;
            $story->name = $request->name;
            $story->feedback = $request->feedback;

            // handle image upload
            if ($request->hasFile('image')) {
                // delete old file if exists
                if (!empty($story->image) && Storage::disk('public')->exists($story->image)) {
                    Storage::disk('public')->delete($story->image);
                }

                // store new file
                $imagePath = $request->file('image')->store('stories', 'public');
                $story->image = $imagePath;
            }

            $story->save();

            return redirect()->route('admin.admin-stories')
                ->with('success', 'Story updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-stories')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteStory(Request $request, $id)
    {
        try {
            $story = Story::findOrFail($id);
            $story->delete();
            return redirect()->route('admin.admin-stories')
                ->with('success', 'Story deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-stories')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }




    // Blogs Start =========================================================================================================================>
    public function adminBlogsView()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('admin.blogs', compact('blogs'));
    }

    public function adminAddBlog(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'short_description' => 'required|string',
                'content' => 'required|string',
                'status' => 'required|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string'
            ]);

            $blog = new Blog();
            $blog->title = $request->title;
            // Generate unique slug
            $slug = Str::slug($request->title);
            $count = Blog::where('slug', 'LIKE', "{$slug}%")->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }
            $blog->slug = $slug;
            $blog->short_description = $request->short_description;
            $blog->content = $request->content;
            $blog->status = $request->status;
            $blog->meta_title = $request->meta_title;
            $blog->meta_description = $request->meta_description;

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('blogs', 'public');
                $blog->image = $imagePath;
            }

            $blog->save();

            return redirect()->route('admin.admin-blogs')->with('success', 'Blog added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-blogs')->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditBlog(Request $request, $id)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'short_description' => 'required|string',
                'content' => 'required|string',
                'status' => 'required|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string'
            ]);

            $blog = Blog::findOrFail($id);
            $blog->title = $request->title;
            
            // Generate slug only if title changes significantly or we just keep old if we don't want to break URLs
            if ($blog->title !== $request->title) {
                $slug = Str::slug($request->title);
                $count = Blog::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $blog->id)->count();
                if ($count > 0) {
                    $slug = $slug . '-' . ($count + 1);
                }
                $blog->slug = $slug;
            }

            $blog->short_description = $request->short_description;
            $blog->content = $request->content;
            $blog->status = $request->status;
            $blog->meta_title = $request->meta_title;
            $blog->meta_description = $request->meta_description;

            if ($request->hasFile('image')) {
                if (!empty($blog->image) && Storage::disk('public')->exists($blog->image)) {
                    Storage::disk('public')->delete($blog->image);
                }
                $imagePath = $request->file('image')->store('blogs', 'public');
                $blog->image = $imagePath;
            }

            $blog->save();

            return redirect()->route('admin.admin-blogs')->with('success', 'Blog updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-blogs')->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteBlog($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            if (!empty($blog->image) && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $blog->delete();

            return redirect()->route('admin.admin-blogs')->with('success', 'Blog deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-blogs')->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }
    // Blogs End ==========================================================================================================================>



    public function adminFaqView()
    {
        $faqs = FAQ::all();

        return view('admin.admin-faq', compact('faqs'));
    }

    public function adminAddFaq(Request $request)
    {
        try {
            $request->validate([
                'question' => 'required|string|max:500',
                'answer' => 'required|string',
            ]);

            $faq = new FAQ();
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->slug = Str::slug(substr($request->question, 0, 50)) . '-' . uniqid();
            $faq->save();

            return redirect()->route('admin.admin-faq')
                ->with('success', 'FAQ added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-faq')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditFaq(Request $request, $id)
    {
        try {
            $request->validate([
                'question' => 'required|string|max:500',
                'answer' => 'required|string',
            ]);

            $faq = FAQ::findOrFail($id);
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->slug = Str::slug(substr($request->question, 0, 50)) . '-' . uniqid();
            $faq->save();

            return redirect()->route('admin.admin-faq')
                ->with('success', 'FAQ updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-faq')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteFaq($id)
    {
        try {
            $faq = FAQ::findOrFail($id);
            $faq->delete();

            return redirect()->route('admin.admin-faq')
                ->with('success', 'FAQ deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-faq')
                ->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }
    // Front Page End ==========================================================================================================================>

    // Course Related Start =========================================================================================================================>
    public function adminBoardsView()
    {
        $boards = Board::latest()->get();

        return view('admin.admin-boards', compact('boards'));
    }

    public function addBoard(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:boards,name',
            ]);

            $board = new Board();
            $board->name = $request->name;
            $board->save();

            return redirect()->back()
                ->with('success', 'Board created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create board: ' . $e->getMessage());
        }
    }

    public function updateBoard(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:boards,name,' . $id,
            ]);

            $board = Board::findOrFail($id);
            $board->name = $request->name;
            $board->save();

            return redirect()->back()
                ->with('success', 'Board updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update board: ' . $e->getMessage());
        }
    }

    public function deleteBoard($id)
    {
        try {
            $board = Board::findOrFail($id);
            $board->delete();

            return redirect()->back()
                ->with('success', 'Board deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete board: ' . $e->getMessage());
        }
    }

    public function adminClassesView(Request $request)
    {
        $query = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*');

        if ($request->filled('board_id')) {
            if ($request->board_id === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $request->board_id);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%");
            });
        }

        $classes = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boards = Board::orderBy('name')->get();

        return view('admin.admin-classes', compact('classes', 'boards'));
    }


    public function addClass(Request $request)
    {
        try {
            $boardId = $request->board_id ?: null;

            $request->validate([
                'board_id' => 'nullable|exists:boards,id',
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('classes', 'name')->where(function ($query) use ($boardId) {
                        return $boardId
                            ? $query->where('board_id', $boardId)
                            : $query->whereNull('board_id');
                    }),
                ],
                'description' => 'required|string|max:255',
            ]);

            $class = new Classes();
            $class->board_id = $boardId;
            $class->name = $request->name;
            $class->description = $request->description;
            $class->slug = Str::slug($request->name);
            $class->save();

            return redirect()->back()
                ->with('success', 'Class created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create class: ' . $e->getMessage());
        }
    }


    public function updateClass(Request $request, $id)
    {
        try {
            $boardId = $request->board_id ?: null;

            $request->validate([
                'board_id' => 'nullable|exists:boards,id',
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('classes', 'name')
                        ->where(function ($query) use ($boardId) {
                            return $boardId
                                ? $query->where('board_id', $boardId)
                                : $query->whereNull('board_id');
                        })
                        ->ignore($id),
                ],
                'description' => 'required|string|max:255',
            ]);

            $class = Classes::findOrFail($id);
            $class->board_id = $boardId;
            $class->name = $request->name;
            $class->description = $request->description;
            $class->slug = Str::slug($request->name);
            $class->save();

            return redirect()->back()
                ->with('success', 'Class updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update class: ' . $e->getMessage());
        }
    }


    public function deleteClass($id)
    {
        try {
            $class = Classes::findOrFail($id);
            $class->delete();

            return redirect()->back()
                ->with('success', 'Class deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete class: ' . $e->getMessage());
        }
    }






    public function adminClassFaqsView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $query = ClassFAQ::with('class.board')
            ->leftJoin('classes', 'class_f_a_q_s.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('class_f_a_q_s.*');

        if ($request->filled('board_id')) {
            if ($request->board_id === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $request->board_id);
            }
        }

        if ($request->filled('class_id')) {
            $query->where('class_f_a_q_s.class_id', $request->class_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('class_f_a_q_s.question', 'like', "%{$search}%")
                  ->orWhere('class_f_a_q_s.answer', 'like', "%{$search}%")
                  ->orWhere('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%");
            });
        }

        $classFaqs = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->orderBy('class_f_a_q_s.id', 'asc')
            ->get();

        return view('admin.admin-class-faqs', compact('boards', 'classes', 'classFaqs'));
    }

    public function addClassFaq(Request $request)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'question' => 'required|string|max:500',
                'answer' => 'required|string|max:2000',
            ]);

            $faq = new ClassFAQ();
            $faq->class_id = $request->class_id;
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->save();

            return redirect()->back()->with('success', 'FAQ added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add FAQ: ' . $e->getMessage());
        }
    }

    public function updateClassFaq(Request $request, $id)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'question' => 'required|string|max:500',
                'answer' => 'required|string|max:2000',
            ]);

            $faq = ClassFAQ::findOrFail($id);
            $faq->class_id = $request->class_id;
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->save();

            return redirect()->back()->with('success', 'FAQ updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update FAQ: ' . $e->getMessage());
        }
    }

    public function deleteClassFaq($id)
    {
        try {
            $faq = ClassFAQ::findOrFail($id);
            $faq->delete();

            return redirect()->back()->with('success', 'FAQ deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete FAQ: ' . $e->getMessage());
        }
    }






    public function adminSubjectsView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class');
        $search = trim((string) $request->input('search', ''));

        $query = Subject::with('class.board')
            ->leftJoin('classes', 'subjects.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('subjects.*');

        if ($boardId !== null && $boardId !== '') {
            if ($boardId === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $boardId);
            }
        }

        if ($classId) {
            $query->where('subjects.class_id', $classId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('subjects.name', 'like', "%{$search}%")
                  ->orWhere('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%");
            });
        }

        $subjects = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->orderBy('subjects.id', 'desc')
            ->paginate(10);
        $subjects->appends($request->all());

        return view('admin.admin-subjects', compact('boards', 'classes', 'subjects', 'classId', 'boardId'));
    }

    public function addSubject(Request $request)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'name' => 'required|string|max:255',
                'bg_color_txt' => 'required|string|max:50',
                'icon_txt' => 'required|string|max:100',
                'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $background_image = null;
            if ($request->hasFile('background_image')) {
                $background_image = $request->file('background_image')->store('subjects', 'public');
            }

            $subject = new Subject();
            $subject->class_id = $request->class_id;
            $subject->name = $request->name;
            $subject->bg_color_txt = $request->bg_color_txt;
            $subject->icon_txt = $request->icon_txt;
            $subject->background_image = $background_image;
            $subject->slug = Str::slug($request->name);
            $subject->save();

            return redirect()->back()->with('success', 'Subject added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add subject: ' . $e->getMessage());
        }
    }


    // public function addSubject(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'class_id' => 'required|exists:classes,id',
    //             'name' => 'required|string|max:255',
    //             'bg_color_txt' => 'required|string|max:50',
    //             'icon_txt' => 'required|string|max:100',
    //         ]);

    //         $background_image = null;
    //         if ($request->hasFile('background_image')) {
    //             $background_image = $request->file('background_image')->store('subjects', 'public');
    //         }

    //         $subject = new Subject();
    //         $subject->class_id = $request->class_id;
    //         $subject->name = $request->name;
    //         $subject->bg_color_txt = $request->bg_color_txt;
    //         $subject->icon_txt = $request->icon_txt;
    //         $subject->slug = Str::slug($request->name);
    //         $subject->save();

    //         return redirect()->back()->with('success', 'Subject added successfully!');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Failed to add subject: ' . $e->getMessage());
    //     }
    // }

    // public function updateSubject(Request $request, $id)
    // {
    //     try {
    //         $request->validate([
    //             'class_id' => 'required|exists:classes,id',
    //             'name' => 'required|string|max:255',
    //             'bg_color_txt' => 'required|string|max:50',
    //             'icon_txt' => 'required|string|max:100',

    //         ]);

    //         $subject = Subject::findOrFail($id);
    //         $subject->class_id = $request->class_id;
    //         $subject->name = $request->name;
    //         $subject->bg_color_txt = $request->bg_color_txt;
    //         $subject->icon_txt = $request->icon_txt;
    //         $subject->slug = Str::slug($request->name);
    //         $subject->save();

    //         return redirect()->back()->with('success', 'Subject updated successfully!');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Failed to update subject: ' . $e->getMessage());
    //     }
    // }

    public function updateSubject(Request $request, $id)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'name' => 'required|string|max:255',
                'bg_color_txt' => 'required|string|max:50',
                'icon_txt' => 'required|string|max:100',
                'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Add validation
            ]);

            $subject = Subject::findOrFail($id);

            // Handle image upload
            if ($request->hasFile('background_image')) {
                // Delete old image if exists
                if ($subject->background_image && Storage::disk('public')->exists($subject->background_image)) {
                    Storage::disk('public')->delete($subject->background_image);
                }

                // Store new image
                $subject->background_image = $request->file('background_image')->store('subjects', 'public');
            }

            $subject->class_id = $request->class_id;
            $subject->name = $request->name;
            $subject->bg_color_txt = $request->bg_color_txt;
            $subject->icon_txt = $request->icon_txt;
            $subject->slug = Str::slug($request->name);
            $subject->save();

            return redirect()->back()->with('success', 'Subject updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update subject: ' . $e->getMessage());
        }
    }

    // public function deleteSubject($id)
    // {
    //     try {
    //         $subject = Subject::findOrFail($id);
    //         $subject->delete();

    //         return redirect()->back()->with('success', 'Subject deleted successfully!');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Failed to delete subject: ' . $e->getMessage());
    //     }
    // }

    public function deleteSubject($id)
    {
        try {
            $subject = Subject::findOrFail($id);

            // Delete the image file if exists
            if ($subject->background_image && Storage::disk('public')->exists($subject->background_image)) {
                Storage::disk('public')->delete($subject->background_image);
            }

            $subject->delete();

            return redirect()->back()->with('success', 'Subject deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete subject: ' . $e->getMessage());
        }
    }





    public function adminChaptersView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class');
        $subjectId = $request->input('subject');
        $search = trim((string) $request->input('search', ''));

        $query = Chapter::with('class.board', 'subject')
            ->leftJoin('classes', 'chapters.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->leftJoin('subjects', 'chapters.subject_id', '=', 'subjects.id')
            ->select('chapters.*');

        if ($boardId !== null && $boardId !== '') {
            if ($boardId === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $boardId);
            }
        }

        if ($classId) {
            $query->where('chapters.class_id', $classId);
        }

        if ($subjectId) {
            $query->where('chapters.subject_id', $subjectId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('chapters.name', 'like', "%{$search}%")
                  ->orWhere('subjects.name', 'like', "%{$search}%")
                  ->orWhere('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%");
            });
        }

        $chapters = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->orderBy('chapters.id', 'desc')
            ->paginate(10);
        $chapters->appends($request->all());

        $subjects = $classId ? Subject::where('class_id', $classId)->get() : collect();

        return view('admin.admin-chapters', compact('boards', 'classes', 'subjects', 'chapters', 'boardId', 'classId', 'subjectId'));
    }


    public function getSubjects($class_id)
    {
        $subjects = Subject::where('class_id', $class_id)->get();
        return response()->json($subjects);
    }


    public function addChapter(Request $request)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'subject_id' => 'required|exists:subjects,id',
                'name' => 'required|string|max:255',
            ]);

            $chapter = new Chapter();
            $chapter->class_id = $request->class_id;
            $chapter->subject_id = $request->subject_id;
            $chapter->name = $request->name;
            $chapter->slug = Str::slug($request->name);
            $chapter->save();

            return redirect()->back()->with('success', 'Chapter added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add chapter: ' . $e->getMessage());
        }
    }

    public function updateChapter(Request $request, $id)
    {
        try {
            $request->validate([
                'class_id' => 'required|exists:classes,id',
                'subject_id' => 'required|exists:subjects,id',
                'name' => 'required|string|max:255',
            ]);

            $chapter = Chapter::findOrFail($id);
            $chapter->class_id = $request->class_id;
            $chapter->subject_id = $request->subject_id;
            $chapter->name = $request->name;
            $chapter->slug = Str::slug($request->name);
            $chapter->save();

            return redirect()->back()->with('success', 'Chapter updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update chapter: ' . $e->getMessage());
        }
    }

    public function deleteChapter($id)
    {
        try {
            $chapter = Chapter::findOrFail($id);
            $chapter->delete();

            return redirect()->back()->with('success', 'Chapter deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete chapter: ' . $e->getMessage());
        }
    }





    public function adminVideosView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class');
        $subjectId = $request->input('subject');
        $chapterId = $request->input('chapter');
        $search = trim((string) $request->input('search', ''));

        $query = Video::with('class.board', 'subject', 'chapter')
            ->leftJoin('classes', 'videos.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->leftJoin('subjects', 'videos.subject_id', '=', 'subjects.id')
            ->leftJoin('chapters', 'videos.chapter_id', '=', 'chapters.id')
            ->select('videos.*');

        if ($boardId !== null && $boardId !== '') {
            if ($boardId === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $boardId);
            }
        }

        if ($classId) {
            $query->where('videos.class_id', $classId);
        }
        if ($subjectId) {
            $query->where('videos.subject_id', $subjectId);
        }
        if ($chapterId) {
            $query->where('videos.chapter_id', $chapterId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('videos.video_title', 'like', "%{$search}%")
                  ->orWhere('chapters.name', 'like', "%{$search}%")
                  ->orWhere('subjects.name', 'like', "%{$search}%")
                  ->orWhere('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%");
            });
        }

        $videos = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->orderBy('videos.id', 'desc')
            ->paginate(10);
        $videos->appends($request->all());

        $subjects = $classId ? Subject::where('class_id', $classId)->get() : collect();
        $chapters = $subjectId ? Chapter::where('subject_id', $subjectId)->get() : collect();

        return view('admin.admin-videos', compact('boards', 'classes', 'subjects', 'chapters', 'videos', 'boardId', 'classId', 'subjectId', 'chapterId'));
    }


    public function getChapters($subjectId)
    {
        $chapters = Chapter::where('subject_id', $subjectId)->get();
        return response()->json($chapters);
    }

    public function addVideo(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'chapter_id' => 'required|exists:chapters,id',
            'video_title' => 'required|string|max:255',
            'video_type' => 'required|in:paid,free',
            'video_link' => 'nullable|url',
            // 'note_link' => 'nullable|url',
            // 'duration' => 'required|string|max:255',
            // 'views' => 'required|string|max:255',
            'video_thumbnail' => 'nullable|image|max:3072',


        ]);

        try {
            // Generate slug
            $slug = Str::slug($request->video_title);

            $thumbnail = null;
            if ($request->hasFile('video_thumbnail')) {
                $thumbnail = ImageHelper::compressAndStore(
                    $request->file('video_thumbnail'),
                    'thumbnails',
                    'public',
                    1000,
                    75
                );
            }

            // Save video
            Video::create([
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'chapter_id' => $request->chapter_id,
                'video_title' => $request->video_title,
                'slug' => $slug,
                'video_type' => $request->video_type,
                'video_link' => $request->video_link,
                'note_link' => $request->note_link,
                'duration' => $request->duration,
                'views' => $request->views,
                'video_description' => $request->video_description,
                'video_thumbnail' => $thumbnail,
                'questions' => $request->questions ? json_encode($request->questions) : null,
                'answers' => $request->answers ? json_encode($request->answers) : null,
                'correct_answers' => $request->correct_answers ? json_encode($request->correct_answers) : null,
            ]);

            return redirect()->back()->with('success', 'Video added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }


    public function updateVideo(Request $request, $id)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'chapter_id' => 'required|exists:chapters,id',
            'video_title' => 'required|string|max:255',
            'video_type' => 'required|in:paid,free',
            'video_link' => 'nullable|url',
            'video_thumbnail' => 'nullable|image|max:3072',
            'note_link' => 'nullable|url',
        ]);

        try {
            $video = Video::findOrFail($id);

            $slug = Str::slug($request->video_title);

            // Handle thumbnail upload or keep old one
            $thumbnail = $video->video_thumbnail;
            if ($request->hasFile('video_thumbnail')) {

                // Delete old thumbnail if exists
                if ($video->video_thumbnail && file_exists(public_path('storage/' . $video->video_thumbnail))) {
                    unlink(public_path('storage/' . $video->video_thumbnail));
                }

                $thumbnail = ImageHelper::compressAndStore(
                    $request->file('video_thumbnail'),
                    'thumbnails',
                    'public',
                    1000,
                    75
                );
            }

            // Build base update array
            $updateData = [
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'chapter_id' => $request->chapter_id,
                'video_title' => $request->video_title,
                'slug' => $slug,
                'video_type' => $request->video_type,
                'video_link' => $request->video_link,
                'note_link' => $request->note_link,
                'duration' => $request->duration,
                'views' => $request->views,
                'video_description' => $request->video_description,
                'video_thumbnail' => $thumbnail,
            ];

            // Only update these if they exist in request
            if ($request->has('questions')) {
                $updateData['questions'] = json_encode($request->questions);
            }
            if ($request->has('answers')) {
                $updateData['answers'] = json_encode($request->answers);
            }
            if ($request->has('correct_answers')) {
                $updateData['correct_answers'] = json_encode($request->correct_answers);
            }

            // Update video record
            $video->update($updateData);

            return redirect()->back()->with('success', 'Video updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }




    public function putPracticeTestOnVideoID(Request $request, $id)
    {
        // Validate
        $request->validate([
            'questions' => 'array',
            'answers' => 'array',
            'correct_answers' => 'array',
        ]);

        // Find video
        $video = Video::findOrFail($id);

        // Convert to JSON (removing empty values)
        $questions = array_filter($request->questions ?? []);
        $answers = array_filter($request->answers ?? []);
        $correct = array_filter($request->correct_answers ?? []);

        // Save as JSON
        $video->questions = json_encode(array_values($questions));
        $video->answers = json_encode(array_values($answers));
        $video->correct_answers = json_encode(array_values($correct));

        $video->save();

        return back()->with('success', 'Practice test saved successfully!');
    }


    public function deleteVideo($id)
    {
        $video = Video::findOrFail($id);
        $video->delete();
        return redirect()->back()->with('success', 'Video deleted successfully!');
    }

    public function adminVideoFeedbacksView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class');
        $subjectId = $request->input('subject');
        $chapterId = $request->input('chapter');
        $search = trim((string) $request->input('search', ''));

        $query = Feedback::with('video.class.board', 'video.subject', 'video.chapter', 'student')
            ->leftJoin('videos', 'feedback.video_id', '=', 'videos.id')
            ->leftJoin('classes', 'videos.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->leftJoin('students', 'feedback.student_id', '=', 'students.id')
            ->select('feedback.*');

        if ($boardId !== null && $boardId !== '') {
            if ($boardId === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $boardId);
            }
        }

        if ($classId) {
            $query->where('videos.class_id', $classId);
        }
        if ($subjectId) {
            $query->where('videos.subject_id', $subjectId);
        }
        if ($chapterId) {
            $query->where('videos.chapter_id', $chapterId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('videos.video_title', 'like', "%{$search}%")
                  ->orWhere('students.student_name', 'like', "%{$search}%")
                  ->orWhere('students.student_id', 'like', "%{$search}%")
                  ->orWhere('students.email', 'like', "%{$search}%")
                  ->orWhere('feedback.feedback', 'like', "%{$search}%");
            });
        }

        $videoFeedbacks = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->orderBy('feedback.id', 'desc')
            ->paginate(8);
        $videoFeedbacks->appends($request->all());

        $subjects = $classId ? Subject::where('class_id', $classId)->get() : collect();
        $chapters = $subjectId ? Chapter::where('subject_id', $subjectId)->get() : collect();

        return view('admin.admin-video-feedbacks', compact('boards', 'classes', 'subjects', 'chapters', 'videoFeedbacks', 'boardId', 'classId', 'subjectId', 'chapterId'));
    }

    public function editVideoFeedback(Request $request, $id)
    {
        $request->validate([
            'rating' => 'nullable|string',
            'feedback' => 'nullable|string',
        ]);

        $feedback = Feedback::findOrFail($id);
        $feedback->rating = $request->rating;
        $feedback->feedback = $request->feedback;
        $feedback->save();
        return redirect()->back()->with('success', 'Feedback updated successfully!');
    }

    public function deleteVideoFeedback($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();
        return redirect()->back()->with('success', 'Feedback deleted successfully!');
    }
    // Course Related End ==========================================================================================================================>

    // Students Related Start =========================================================================================================================>
    public function adminStudentsView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class_id');
        $search = $request->input('search');
        $paymentStatus = $request->input('payment_status');
        $perPage = (int) $request->input('per_page', 10);

        if (!in_array($perPage, [5, 8, 10, 15, 25, 50, 100])) {
            $perPage = 10;
        }

        $query = Student::with(['classes.board', 'groundPartner', 'subscribers', 'transactions'])->orderBy('id', 'desc');

        if ($boardId !== null && $boardId !== '') {
            $query->whereHas('classes', function ($cq) use ($boardId) {
                if ($boardId === 'none') {
                    $cq->whereNull('board_id');
                } else {
                    $cq->where('board_id', $boardId);
                }
            });
        }

        if (!empty($classId)) {
            $query->where('class_id', $classId);
        }

        if (!empty($search)) {
            $searchTrimmed = trim($search);
            $query->where(function ($q) use ($searchTrimmed) {
                $q->where('student_name', 'like', '%' . $searchTrimmed . '%')
                  ->orWhere('student_id', 'like', '%' . $searchTrimmed . '%')
                  ->orWhere('email', 'like', '%' . $searchTrimmed . '%')
                  ->orWhere('mobile', 'like', '%' . $searchTrimmed . '%');
            });
        }

        if (!empty($paymentStatus)) {
            if ($paymentStatus === 'waiver') {
                $query->where('type', 'waiver');
            } elseif ($paymentStatus === 'active') {
                $query->where('type', '!=', 'waiver')
                    ->whereHas('subscribers', function ($sq) {
                        $sq->where('status', 'active')->where(function ($eq) {
                            $eq->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', now()->toDateString());
                        });
                    });
            } elseif ($paymentStatus === 'expired') {
                $query->where('type', '!=', 'waiver')
                    ->where(function ($q) {
                        $q->whereHas('subscribers', function ($sq) {
                            $sq->where('status', 'inactive')
                               ->orWhereDate('expiry_date', '<', now()->toDateString());
                        })
                        ->whereDoesntHave('subscribers', function ($sq) {
                            $sq->where('status', 'active')->whereDate('expiry_date', '>=', now()->toDateString());
                        });
                    });
            } elseif ($paymentStatus === 'not_subscribed') {
                $query->where('type', '!=', 'waiver')
                    ->whereDoesntHave('subscribers')
                    ->whereDoesntHave('transactions', function ($tq) {
                        $tq->where('status', 'success');
                    });
            }
        }

        $students = $query->paginate($perPage);
        $students->appends($request->all());

        return view('admin.admin-students', compact('students', 'boards', 'classes', 'boardId', 'classId', 'search', 'paymentStatus', 'perPage'));
    }

    public function adminAddStudent(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:regular,waiver',
                'parent_name' => 'required|string|max:255',
                'student_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'mobile' => 'required|string|max:20',
                'age' => 'required|string|max:3',
                'class_id' => 'required|exists:classes,id',
                'password' => 'required|string|min:6|confirmed',
            ]);

            // ----- AUTO GENERATE STUDENT ID -----
            $year = date('y'); // e.g., "25" for 2025
            $prefix = "SW";

            // ----- AUTO GENERATE STUDENT ID -----
            $studentId = Student::generateStudentId($request->class_id);

            // ----- SAVE STUDENT -----
            $student = new Student();
            $student->type = $request->type;
            $student->parent_name = $request->parent_name;
            $student->student_name = $request->student_name;
            $student->email = $request->email;
            $student->mobile = $request->mobile;
            $student->age = $request->age;
            $student->class_id = $request->class_id;
            $student->student_id = $studentId;
            $student->password = Hash::make($request->password);
            $student->save();

            if ($student->type === 'waiver') {
                $fees = Fees::where('class_id', $student->class_id)->first() ?? Fees::first();
                if ($fees) {
                    Subscribers::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $student->class_id,
                        ],
                        [
                            'fees_id' => $fees->id,
                            'subscription_date' => now(),
                            'expiry_date' => now()->addYears(100)->format('Y-m-d'),
                            'status' => 'active',
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', 'Student added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEditStudent(Request $request, $id)
    {
        try {
            $request->validate([
                'type' => 'required|in:regular,waiver',
                'parent_name' => 'required|string|max:255',
                'student_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email,' . $id,
                'mobile' => 'required|string|max:20',
                'age' => 'required|string|max:3',
                'class_id' => 'required|exists:classes,id',
                'password' => 'nullable|string|min:6|confirmed',
            ]);

            $student = Student::findOrFail($id);

            // Check if class_id changed
            if ($student->class_id != $request->class_id) {
                $student->student_id = Student::generateStudentId($request->class_id);
            }

            // ----- UPDATE STUDENT ----- 
            $student->type = $request->type;
            $student->parent_name = $request->parent_name;
            $student->student_name = $request->student_name;
            $student->email = $request->email;
            $student->mobile = $request->mobile;
            $student->age = $request->age;
            $student->class_id = $request->class_id;

            if (!empty($request->password)) {
                $student->password = Hash::make($request->password);
            }

            $student->save();

            if ($student->type === 'waiver') {
                $fees = Fees::where('class_id', $student->class_id)->first() ?? Fees::first();
                if ($fees) {
                    Subscribers::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $student->class_id,
                        ],
                        [
                            'fees_id' => $fees->id,
                            'subscription_date' => now(),
                            'expiry_date' => now()->addYears(100)->format('Y-m-d'),
                            'status' => 'active',
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', 'Student updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminDeleteStudent($id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->delete();
            return redirect()->back()->with('success', 'Student deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminStudentTypeChangeIntoWaiver(Request $request, $id)
    {
        try {
            $student = Student::findOrFail($id);

            if ($student->type === 'regular') {
                $student->type = 'waiver';
                $student->save();

                // Ensure active lifetime subscription
                $fees = Fees::where('class_id', $student->class_id)->first() ?? Fees::first();
                if ($fees) {
                    Subscribers::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $student->class_id,
                        ],
                        [
                            'fees_id' => $fees->id,
                            'subscription_date' => now(),
                            'expiry_date' => now()->addYears(100)->format('Y-m-d'), // 100 years lifetime access
                            'status' => 'active',
                        ]
                    );
                }

                return redirect()->back()->with('success', 'Student type changed to waiver successfully! Full free access granted.');
            } else {
                return redirect()->back()->with('error', 'Only regular students can be changed to waiver.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminStudentTypeChangeIntoRegular(Request $request, $id)
    {
        try {
            $student = Student::findOrFail($id);

            if ($student->type === 'waiver') {
                $student->type = 'regular';
                $student->save();

                return redirect()->back()->with('success', 'Student type changed to regular successfully!');
            } else {
                return redirect()->back()->with('error', 'Only waiver students can be changed to regular.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminTuitionFeesView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        $boardId = $request->input('board_id');
        $classId = $request->input('class_id');
        $search = trim((string) $request->input('search', ''));

        $query = Fees::with('class.board')
            ->leftJoin('classes', 'fees.class_id', '=', 'classes.id')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('fees.*');

        if ($boardId !== null && $boardId !== '') {
            if ($boardId === 'none') {
                $query->whereNull('classes.board_id');
            } else {
                $query->where('classes.board_id', $boardId);
            }
        }

        if (!empty($classId)) {
            $query->where('fees.class_id', $classId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('classes.name', 'like', "%{$search}%")
                  ->orWhere('boards.name', 'like', "%{$search}%")
                  ->orWhere('fees.amount', 'like', "%{$search}%");
            });
        }

        $feeses = $query
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        return view('admin.admin-tuition-fees', compact('boards', 'classes', 'feeses', 'boardId', 'classId'));
    }

    public function adminTuitionFeesAdd(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'amount' => 'required|numeric',
        ]);

        Fees::create([
            'class_id' => $request->class_id,
            'amount' => $request->amount,
        ]);

        return back()->with('success', 'Fees added successfully');
    }

    public function adminTuitionFeesUpdate(Request $request, $id)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'amount' => 'required|numeric',
        ]);

        $fees = Fees::findOrFail($id);

        $fees->class_id = $request->class_id;
        $fees->amount = $request->amount;
        $fees->save();

        return back()->with('success', 'Fees updated successfully');
    }


    public function adminTuitionFeesDelete($id)
    {
        try {
            $fees = Fees::findOrFail($id);

            // Delete QR image if exists (cleaning up old ones)
            if ($fees->qrimage && file_exists(public_path('storage/' . $fees->qrimage))) {
                unlink(public_path('storage/' . $fees->qrimage));
            }

            $fees->delete();
            return redirect()->back()->with('success', 'Tuition fees deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }



    public function adminFeesReportView(Request $request)
    {
        $classes = Classes::all();

        // Get filters from request
        $classId = $request->input('class_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');

        // Build query with relationships
        $query = Subscribers::with(['student.transactions', 'class', 'fees'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($fromDate) {
            $query->whereDate('subscription_date', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('subscription_date', '<=', $toDate);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $subscribers = $query->paginate(15);

        return view('admin.admin-fees-report', compact('classes', 'subscribers', 'classId', 'fromDate', 'toDate', 'status'));
    }

    // In acceptFees method
    public function acceptFees($id)
    {
        $subscriber = \App\Models\Subscribers::with('fees')->findOrFail($id);

        $subscriber->update([
            'status' => 'active',
            'expiry_date' => now()->addMonth()
        ]);

        // Record offline payment transaction if not already present
        Transaction::firstOrCreate(
            [
                'razorpay_payment_id' => 'OFFLINE-SUB-' . $subscriber->id,
            ],
            [
                'student_id' => $subscriber->student_id,
                'class_id' => $subscriber->class_id,
                'amount' => $subscriber->fees->amount ?? 0,
                'payment_method' => 'manual_receipt',
                'status' => 'success',
            ]
        );

        // Send acceptance email
        Mail::to($subscriber->student->email)->send(new SubscriptionActivateInactiveMail([
            'status' => 'active',
            'student_name' => $subscriber->student->student_name,
            'class_name' => $subscriber->class->name,
            'class_id' => $subscriber->class_id,
            'subject_id' => $subscriber->subject_id,
            'subscription_date' => $subscriber->subscription_date,
            'expiry_date' => $subscriber->expiry_date
        ]));

        return redirect()->back()->with('success', 'Payment accepted successfully! Student subscription is now active.');
    }

    // In rejectFees method
    public function rejectFees($id)
    {
        $subscriber = \App\Models\Subscribers::findOrFail($id);

        $subscriber->update([
            'status' => 'inactive'
        ]);

        // Send rejection email
        Mail::to($subscriber->student->email)->send(new SubscriptionActivateInactiveMail([
            'status' => 'inactive',
            'student_name' => $subscriber->student->student_name,
            'class_name' => $subscriber->class->name,
            'class_id' => $subscriber->class_id,
            'subject_id' => $subscriber->subject_id,
            'subscription_date' => $subscriber->subscription_date
        ]));

        return redirect()->back()->with('success', 'Payment rejected successfully!');
    }

    public function exportFeesReport(Request $request)
    {
        $classId = $request->input('class_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');

        // Build query
        $query = Subscribers::with(['student', 'class', 'fees']);

        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($fromDate) {
            $query->whereDate('subscription_date', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('subscription_date', '<=', $toDate);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $subscribers = $query->get();

        // Create CSV
        $filename = 'fees_report_' . date('Y-m-d_H-i-s') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Add headers
        fputcsv($output, ['SL', 'Student ID', 'Student Name', 'Email', 'Phone', 'Class', 'Amount', 'Subscription Date', 'Expiry Date', 'Status']);

        // Add data
        foreach ($subscribers as $index => $subscriber) {
            fputcsv($output, [
                $index + 1,
                $subscriber->student->student_id ?? 'N/A',
                $subscriber->student->student_name ?? 'N/A',
                $subscriber->student->email ?? 'N/A',
                $subscriber->student->mobile ?? 'N/A',
                $subscriber->class->name ?? 'N/A',
                number_format($subscriber->fees->amount ?? 0, 2),
                $subscriber->subscription_date ? date('d-m-Y', strtotime($subscriber->subscription_date)) : 'N/A',
                $subscriber->expiry_date ? date('d-m-Y', strtotime($subscriber->expiry_date)) : 'N/A',
                ucfirst($subscriber->status)
            ]);
        }

        fclose($output);
        exit;
    }

    public function adminPaymentsView(Request $request)
    {
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        // Get filter inputs
        $search = $request->input('search');
        $boardId = $request->input('board_id');
        $classId = $request->input('class_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');

        // Build base query
        $query = Transaction::with(['student.groundPartner', 'student.subscribers', 'class.board'])
            ->latest('created_at');

        // Apply board filter
        if ($boardId !== null && $boardId !== '') {
            $query->whereHas('class', function ($cq) use ($boardId) {
                if ($boardId === 'none') {
                    $cq->whereNull('board_id');
                } else {
                    $cq->where('board_id', $boardId);
                }
            });
        }

        // Apply search keyword filter
        if ($request->filled('search')) {
            $searchTrimmed = trim($search);
            $query->where(function ($q) use ($searchTrimmed) {
                $q->where('razorpay_payment_id', 'like', "%{$searchTrimmed}%")
                  ->orWhere('razorpay_order_id', 'like', "%{$searchTrimmed}%")
                  ->orWhere('payment_method', 'like', "%{$searchTrimmed}%")
                  ->orWhereHas('student', function ($sq) use ($searchTrimmed) {
                      $sq->where('student_name', 'like', "%{$searchTrimmed}%")
                         ->orWhere('student_id', 'like', "%{$searchTrimmed}%")
                         ->orWhere('email', 'like', "%{$searchTrimmed}%")
                         ->orWhere('mobile', 'like', "%{$searchTrimmed}%");
                  })
                  ->orWhereHas('class', function ($cq) use ($searchTrimmed) {
                      $cq->where('name', 'like', "%{$searchTrimmed}%");
                  });
            });
        }

        // Apply class filter
        if ($request->filled('class_id')) {
            $query->where('class_id', $classId);
        }

        // Apply date range filters
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay(),
            ]);
        } elseif ($request->filled('from_date')) {
            $query->where('created_at', '>=', Carbon::parse($fromDate)->startOfDay());
        } elseif ($request->filled('to_date')) {
            $query->where('created_at', '<=', Carbon::parse($toDate)->endOfDay());
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $status);
        }

        // Apply payment method filter
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $paymentMethod);
        }

        // Metrics calculations matching current query / overall
        $totalPaymentsCount = (clone $query)->count();
        $totalAmountCollected = (float) (clone $query)->where('status', 'success')->sum('amount');
        $successfulPaymentsCount = (clone $query)->where('status', 'success')->count();
        $todayCollection = (float) Transaction::where('status', 'success')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        // Paginate results preserving filters in pagination links
        $transactions = $query->paginate(15)->withQueryString();

        // Get unique payment methods for dropdown
        $paymentMethods = Transaction::whereNotNull('payment_method')
            ->where('payment_method', '!=', '')
            ->distinct()
            ->pluck('payment_method');

        return view('admin.admin-payments', compact(
            'boards',
            'classes',
            'transactions',
            'totalPaymentsCount',
            'totalAmountCollected',
            'successfulPaymentsCount',
            'todayCollection',
            'paymentMethods',
            'search',
            'boardId',
            'classId',
            'fromDate',
            'toDate',
            'status',
            'paymentMethod'
        ));
    }

    public function exportPayments(Request $request)
    {
        $search = $request->input('search');
        $boardId = $request->input('board_id');
        $classId = $request->input('class_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');
        $format = strtolower($request->input('format', 'xlsx'));

        $filename = 'payments_report_' . date('Y_m_d_His');

        if ($format === 'csv') {
            try {
                return Excel::download(
                    new PaymentsExport($search, $classId, $fromDate, $toDate, $status, $paymentMethod, null, $boardId),
                    $filename . '.csv',
                    \Maatwebsite\Excel\Excel::CSV
                );
            } catch (\Throwable $e) {
                return $this->streamPaymentsCsv($search, $classId, $fromDate, $toDate, $status, $paymentMethod, $filename);
            }
        }

        try {
            return Excel::download(
                new PaymentsExport($search, $classId, $fromDate, $toDate, $status, $paymentMethod, null, $boardId),
                $filename . '.xlsx'
            );
        } catch (\Throwable $e) {
            return $this->streamPaymentsCsv($search, $classId, $fromDate, $toDate, $status, $paymentMethod, $filename);
        }
    }

    private function streamPaymentsCsv($search, $classId, $fromDate, $toDate, $status, $paymentMethod, $filename, $studentId = null)
    {
        $export = new PaymentsExport($search, $classId, $fromDate, $toDate, $status, $paymentMethod, $studentId);
        $transactions = $export->query()->get();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $export->headings());

        foreach ($transactions as $tx) {
            fputcsv($output, $export->map($tx));
        }

        fclose($output);
        exit;
    }

    public function adminStudentPaymentsView($id, Request $request)
    {
        $student = Student::with(['classes', 'groundPartner', 'subscribers.fees'])->findOrFail($id);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');
        $search = $request->input('search');

        $query = Transaction::where('student_id', $student->id)->with('class')->latest('created_at');

        if ($request->filled('search')) {
            $searchTrimmed = trim($search);
            $query->where(function ($q) use ($searchTrimmed) {
                $q->where('razorpay_payment_id', 'like', "%{$searchTrimmed}%")
                  ->orWhere('razorpay_order_id', 'like', "%{$searchTrimmed}%")
                  ->orWhere('payment_method', 'like', "%{$searchTrimmed}%");
            });
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay(),
            ]);
        } elseif ($request->filled('from_date')) {
            $query->where('created_at', '>=', Carbon::parse($fromDate)->startOfDay());
        } elseif ($request->filled('to_date')) {
            $query->where('created_at', '<=', Carbon::parse($toDate)->endOfDay());
        }

        if ($request->filled('status')) {
            $query->where('status', $status);
        }

        // Summary stats for this specific student
        $totalPaid = (float) Transaction::where('student_id', $student->id)->where('status', 'success')->sum('amount');
        $totalTransactionsCount = Transaction::where('student_id', $student->id)->count();
        $successfulPaymentsCount = Transaction::where('student_id', $student->id)->where('status', 'success')->count();
        $pendingPaymentsCount = Transaction::where('student_id', $student->id)->where('status', 'pending')->count();

        $transactions = $query->paginate(15)->withQueryString();

        $subscriber = $student->subscribers->firstWhere('class_id', $student->class_id) ?? $student->subscribers->first();

        return view('admin.admin-student-payments', compact(
            'student',
            'transactions',
            'totalPaid',
            'totalTransactionsCount',
            'successfulPaymentsCount',
            'pendingPaymentsCount',
            'subscriber',
            'fromDate',
            'toDate',
            'status',
            'search'
        ));
    }

    public function exportStudentPayments($id, Request $request)
    {
        $student = Student::findOrFail($id);

        $search = $request->input('search');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');
        $format = strtolower($request->input('format', 'xlsx'));

        $safeStudentId = preg_replace('/[^A-Za-z0-9\-]/', '_', $student->student_id ?? $student->id);
        $filename = 'student_payments_' . $safeStudentId . '_' . date('Y_m_d_His');

        if ($format === 'csv') {
            try {
                return Excel::download(
                    new PaymentsExport($search, null, $fromDate, $toDate, $status, null, $student->id),
                    $filename . '.csv',
                    \Maatwebsite\Excel\Excel::CSV
                );
            } catch (\Throwable $e) {
                return $this->streamPaymentsCsv($search, null, $fromDate, $toDate, $status, null, $filename, $student->id);
            }
        }

        try {
            return Excel::download(
                new PaymentsExport($search, null, $fromDate, $toDate, $status, null, $student->id),
                $filename . '.xlsx'
            );
        } catch (\Throwable $e) {
            return $this->streamPaymentsCsv($search, null, $fromDate, $toDate, $status, null, $filename, $student->id);
        }
    }
    // Students Related End ==========================================================================================================================>

    // Enquiry Start =========================================================================================================================>
    public function adminEnquiryView()
    {

        $enquiries = ContactUs::orderBy('id', 'desc')->paginate(8);

        return view('admin.admin-enquiry', compact('enquiries'));
    }

    public function adminEnquiryReply(Request $request, $id)
    {
        try {
            $request->validate([
                'reply' => 'required|string',
                'subject' => 'required|string|max:255',
            ]);

            $enquiry = ContactUs::findOrFail($id);
            $enquiry->reply = $request->reply;
            $enquiry->save();

            // Send email to the enquirer
            Mail::to($enquiry->email)->send(new \App\Mail\EnquiryReply(
                $request->reply,
                $request->subject,
                $enquiry->name
            ));

            return redirect()->back()->with('success', 'Reply sent successfully via email!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }

    public function adminEnquiryDelete($id)
    {
        try {
            $enquiry = ContactUs::findOrFail($id);
            $enquiry->delete();
            return redirect()->back()->with('success', 'Enquiry deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }
    // Enquiry End ==========================================================================================================================>

    // Waver Start =========================================================================================================================>
    public function adminWaverProfilesView()
    {

        return view('admin.admin-waver-profiles');
    }

    public function adminWaverRequestView()
    {

        $waverRequests = WaverRequest::with('class')->orderBy('id', 'desc')->paginate(8);

        return view('admin.admin-wavers-request', compact('waverRequests'));
    }

    public function adminWaiverMailBack($id)
    {
        $waiver = WaverRequest::findOrFail($id);

        $data = [
            'p_name' => $waiver->p_name,
            'c_name' => $waiver->c_name,
            'email' => $waiver->email,
            'messageContent' => 'We have reviewed your waiver request and it has been approved!',
        ];

        // Send mail
        Mail::to($waiver->email)->send(new WaiverMailBack($data));

        // Update mail_status after sending mail
        $waiver->update(['mail_status' => 1]);

        return back()->with('success', 'Waiver mail sent successfully to parent!');
    }


    public function adminWaiverAccept(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:4',
        ]);

        $waiver = WaverRequest::findOrFail($id);

        // Find existing student or create a new student
        $student = Student::where('email', $waiver->email)->first();

        if ($student) {
            $student->type = 'waiver';
            $student->password = Hash::make($request->password);
            $student->class_id = $waiver->class_id;
            if (!empty($waiver->c_name)) $student->student_name = $waiver->c_name;
            if (!empty($waiver->p_name)) $student->parent_name = $waiver->p_name;
            if (!empty($waiver->mobile)) $student->mobile = $waiver->mobile;
            if (!empty($waiver->c_age)) $student->age = $waiver->c_age;
            $student->save();
        } else {
            // Auto generate student ID
            $studentId = Student::generateStudentId($waiver->class_id);

            $student = Student::create([
                'type' => 'waiver',
                'student_name' => $waiver->c_name ?? 'Student',
                'parent_name' => $waiver->p_name ?? 'Parent',
                'email' => $waiver->email,
                'mobile' => $waiver->mobile ?? '',
                'age' => $waiver->c_age ?? '0',
                'class_id' => $waiver->class_id,
                'student_id' => $studentId,
                'password' => Hash::make($request->password),
            ]);
        }

        // Ensure active lifetime subscriber record for this student
        $fees = Fees::where('class_id', $waiver->class_id)->first() ?? Fees::first();
        if ($fees) {
            Subscribers::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'class_id' => $waiver->class_id,
                ],
                [
                    'fees_id' => $fees->id,
                    'subscription_date' => now(),
                    'expiry_date' => now()->addYears(100)->format('Y-m-d'), // 100 years lifetime access
                    'status' => 'active',
                ]
            );
        }

        $data = [
            'email' => $waiver->email,
            'p_name' => $waiver->p_name,
            'c_name' => $waiver->c_name,
            'class_name' => Classes::find($waiver->class_id)->name ?? 'Unknown Class',
            'password' => $request->password,
        ];

        Mail::to($waiver->email)->send(new WaiverAcceptMail($data));

        // Update status after sending mail
        $waiver->update(['status' => 'accepted']);

        return back()->with('success', 'Waiver accepted! Student account created/updated with free waiver access and email sent.');
    }


    public function adminWaiverReject(Request $request, $id)
    {
        $waiver = WaverRequest::findOrFail($id);

        $data = [
            'p_name' => $waiver->p_name,
            'c_name' => $waiver->c_name,
            'email' => $waiver->email,
        ];

        Mail::to($waiver->email)->send(new WaiverRejectMail($data));

        $waiver->update(['status' => 'rejected']);

        return back()->with('success', 'Waiver rejection email sent successfully!');
    }

    public function adminWaverRequestDelete($id)
    {
        try {
            $waverRequest = WaverRequest::findOrFail($id);
            $waverRequest->delete();
            return redirect()->back()->with('success', 'Waver request deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage());
        }
    }
    // Waver End ==========================================================================================================================>




    // Admin Referrals Module ========================================================================================================>
    public function adminReferralsView(Request $request)
    {
        $query = Referral::query();

        // Search Filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('student_id', 'like', '%' . $request->search . '%')
                  ->orWhere('referral_code', 'like', '%' . $request->search . '%');
            });
        }

        // Date Filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->from_date)->startOfDay(),
                Carbon::parse($request->to_date)->endOfDay()
            ]);
        }

        $referrals = $query->latest()->paginate(15)->withQueryString();

        // KPIs
        $totalReferrals = Referral::count();
        $monthlyReferrals = Referral::whereMonth('created_at', Carbon::now()->month)
                                    ->whereYear('created_at', Carbon::now()->year)
                                    ->count();

        return view('admin.referral.index', compact('referrals', 'totalReferrals', 'monthlyReferrals'));
    }

    public function exportReferrals(Request $request)
    {
        return Excel::download(
            new ReferralsExport($request->search, $request->from_date, $request->to_date), 
            'referrals_' . date('Y_m_d_His') . '.xlsx'
        );
    }
    // Admin Referrals Module ========================================================================================================>


    // Executive Partners (EP) Module =================================================================================================>
    public function adminExecutivePartnersView(Request $request)
    {
        $query = ExecutivePartner::withCount('groundPartners');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $executivePartners = $query->latest()->paginate(15)->withQueryString();

        $totalEP = ExecutivePartner::count();
        $activeEP = ExecutivePartner::where('status', 'Active')->count();
        $inactiveEP = ExecutivePartner::where('status', 'Inactive')->count();
        $totalGP = GroundPartner::count();

        return view('admin.admin-executive-partners', compact(
            'executivePartners',
            'totalEP',
            'activeEP',
            'inactiveEP',
            'totalGP'
        ));
    }

    public function adminAddExecutivePartner(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:100|unique:executive_partners,code',
                'mobile' => 'required|string|max:20',
                'status' => 'required|string|in:Active,Inactive',
            ]);

            ExecutivePartner::create([
                'name' => $request->name,
                'code' => trim($request->code),
                'mobile' => trim($request->mobile),
                'status' => $request->status,
            ]);

            return redirect()->route('admin.admin-executive-partners')->with('success', 'Executive Partner added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-executive-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminEditExecutivePartner(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => ['required', 'string', 'max:100', Rule::unique('executive_partners', 'code')->ignore($id)],
                'mobile' => 'required|string|max:20',
                'status' => 'required|string|in:Active,Inactive',
            ]);

            $ep = ExecutivePartner::findOrFail($id);
            $ep->update([
                'name' => $request->name,
                'code' => trim($request->code),
                'mobile' => trim($request->mobile),
                'status' => $request->status,
            ]);

            return redirect()->route('admin.admin-executive-partners')->with('success', 'Executive Partner updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-executive-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminDeleteExecutivePartner($id)
    {
        try {
            $ep = ExecutivePartner::findOrFail($id);
            $ep->delete();
            return redirect()->route('admin.admin-executive-partners')->with('success', 'Executive Partner deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-executive-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminToggleExecutivePartnerStatus($id)
    {
        try {
            $ep = ExecutivePartner::findOrFail($id);
            $ep->status = $ep->status === 'Active' ? 'Inactive' : 'Active';
            $ep->save();
            return redirect()->back()->with('success', "Partner status updated to {$ep->status}!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    // Executive Partners (EP) Module =================================================================================================>


    // Ground Partners (GP) Module ====================================================================================================>
    public function adminGroundPartnersView(Request $request)
    {
        $query = GroundPartner::with('executivePartner')->withCount('students');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ep_id')) {
            $query->where('ep_id', $request->ep_id);
        }

        $groundPartners = $query->latest()->paginate(15)->withQueryString();
        $executivePartners = ExecutivePartner::orderBy('name')->get();

        $totalGP = GroundPartner::count();
        $activeGP = GroundPartner::where('status', 'Active')->count();
        $inactiveGP = GroundPartner::where('status', 'Inactive')->count();

        return view('admin.admin-ground-partners', compact(
            'groundPartners',
            'executivePartners',
            'totalGP',
            'activeGP',
            'inactiveGP'
        ));
    }

    public function adminAddGroundPartner(Request $request)
    {
        try {
            $request->validate([
                'ep_id' => 'required|exists:executive_partners,id',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:100|unique:ground_partners,code',
                'mobile' => 'required|string|max:20',
                'status' => 'required|string|in:Active,Inactive',
                'free_flag' => 'nullable|boolean',
                'no_of_free_days' => 'nullable|integer|min:0|max:3650',
            ]);

            $freeFlag = $request->boolean('free_flag');

            GroundPartner::create([
                'ep_id' => $request->ep_id,
                'name' => $request->name,
                'code' => trim($request->code),
                'mobile' => trim($request->mobile),
                'status' => $request->status,
                'free_flag' => $freeFlag,
                'no_of_free_days' => $freeFlag ? (int) ($request->no_of_free_days ?? 0) : 0,
            ]);

            return redirect()->route('admin.admin-ground-partners')->with('success', 'Ground Partner added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-ground-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminEditGroundPartner(Request $request, $id)
    {
        try {
            $request->validate([
                'ep_id' => 'required|exists:executive_partners,id',
                'name' => 'required|string|max:255',
                'code' => ['required', 'string', 'max:100', Rule::unique('ground_partners', 'code')->ignore($id)],
                'mobile' => 'required|string|max:20',
                'status' => 'required|string|in:Active,Inactive',
                'free_flag' => 'nullable|boolean',
                'no_of_free_days' => 'nullable|integer|min:0|max:3650',
            ]);

            $freeFlag = $request->boolean('free_flag');

            $gp = GroundPartner::findOrFail($id);
            $gp->update([
                'ep_id' => $request->ep_id,
                'name' => $request->name,
                'code' => trim($request->code),
                'mobile' => trim($request->mobile),
                'status' => $request->status,
                'free_flag' => $freeFlag,
                'no_of_free_days' => $freeFlag ? (int) ($request->no_of_free_days ?? 0) : 0,
            ]);

            return redirect()->route('admin.admin-ground-partners')->with('success', 'Ground Partner updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-ground-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminDeleteGroundPartner($id)
    {
        try {
            $gp = GroundPartner::findOrFail($id);
            $gp->delete();
            return redirect()->route('admin.admin-ground-partners')->with('success', 'Ground Partner deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.admin-ground-partners')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminToggleGroundPartnerStatus($id)
    {
        try {
            $gp = GroundPartner::findOrFail($id);
            $gp->status = $gp->status === 'Active' ? 'Inactive' : 'Active';
            $gp->save();
            return redirect()->back()->with('success', "Partner status updated to {$gp->status}!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function adminViewGroundPartner(Request $request, $id)
    {
        $gp = GroundPartner::with('executivePartner')->findOrFail($id);
        $executivePartners = ExecutivePartner::orderBy('name')->get();
        $boards = Board::orderBy('name')->get();
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();

        // Only show students who have completed payment
        $query = Student::where('gp_id', $gp->id)
            ->where(function ($q) {
                $q->whereHas('gpReferrals', function ($r) {
                    $r->where('payment_status', 'paid')->orWhereNotNull('payment_id');
                })->orWhereHas('transactions', function ($t) {
                    $t->where('status', 'success');
                })->orWhereHas('subscribers', function ($s) {
                    $s->where('status', 'active');
                });
            })
            ->with(['classes.board', 'gpReferrals', 'transactions', 'subscribers']);

        // Board filter
        if ($request->filled('board_id')) {
            $boardId = $request->board_id;
            $query->whereHas('classes', function ($cq) use ($boardId) {
                if ($boardId === 'none') {
                    $cq->whereNull('board_id');
                } else {
                    $cq->where('board_id', $boardId);
                }
            });
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Class filter
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate(15)->withQueryString();

        // Metrics for this GP
        $totalStudents = Student::where('gp_id', $gp->id)->count();
        $paidStudents = Student::where('gp_id', $gp->id)
            ->where(function ($q) {
                $q->whereHas('gpReferrals', function ($r) {
                    $r->where('payment_status', 'paid')->orWhereNotNull('payment_id');
                })->orWhereHas('transactions', function ($t) {
                    $t->where('status', 'success');
                })->orWhereHas('subscribers', function ($s) {
                    $s->where('status', 'active');
                });
            })->count();
        $unpaidStudents = max(0, $totalStudents - $paidStudents);

        $totalCollected = (float) Transaction::whereIn('student_id', function ($sub) use ($gp) {
            $sub->select('id')->from('students')->where('gp_id', $gp->id);
        })->where('status', 'success')->sum('amount');

        if ($totalCollected == 0) {
            $totalCollected = (float) GpReferral::where('gp_id', $gp->id)->where('payment_status', 'paid')->sum('amount');
        }

        // Optional list of other GPs under the same or selected EP for quick switching
        $otherGps = GroundPartner::where('ep_id', $gp->ep_id)->orderBy('name')->get();

        return view('admin.admin-ground-partner-view', compact(
            'gp',
            'students',
            'boards',
            'classes',
            'executivePartners',
            'otherGps',
            'totalStudents',
            'paidStudents',
            'unpaidStudents',
            'totalCollected'
        ));
    }
    // Ground Partners (GP) Module ====================================================================================================>

    // App Banners (Ads) Module ======================================================================================================>
    public function adminBannersView()
    {
        $banners = AppBanner::orderBy('sort_order', 'asc')->orderBy('id', 'desc')->get();
        return view('admin.admin-banners', compact('banners'));
    }

    public function addAppBanner(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $path = ImageHelper::compressAndStore(
            $request->file('image'),
            'app_banners',
            'public',
            1200,
            78
        );

        AppBanner::create([
            'image' => $path,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'App ad banner added successfully!');
    }

    public function updateAppBanner(Request $request, $id)
    {
        $banner = AppBanner::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($banner->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($banner->image);
            }
            $banner->image = ImageHelper::compressAndStore(
                $request->file('image'),
                'app_banners',
                'public',
                1200,
                78
            );
        }

        $banner->sort_order = (int) ($request->sort_order ?? 0);
        $banner->is_active = $request->boolean('is_active');
        $banner->save();

        return redirect()->back()->with('success', 'App ad banner updated successfully!');
    }

    public function deleteAppBanner($id)
    {
        $banner = AppBanner::findOrFail($id);
        if ($banner->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($banner->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();

        return redirect()->back()->with('success', 'App ad banner deleted successfully!');
    }
    // App Banners (Ads) Module ======================================================================================================>
}
