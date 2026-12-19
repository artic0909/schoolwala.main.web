@extends('layouts.app')

@section('title', Auth::user()->student_name . ' - Update Profile - Schoolwala')
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />

<style>
    .sticky-cta {
        display: none !important;
    }

    .up-container {
        max-width: 1200px;
        margin: 28px auto 70px;
        padding: 0 18px;
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    /* Top Bar */
    .up-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .up-crumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: #6b7280;
        background: #ffffff;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .up-crumb a {
        color: #6b7280;
        text-decoration: none;
        font-weight: 500;
    }

    .up-crumb a:hover {
        color: #ff8a00;
    }

    .up-crumb .current {
        color: #111827;
        font-weight: 700;
    }

    .up-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .up-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 11px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        border: 1.5px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .up-btn:hover {
        border-color: #ff8a00;
        color: #ff8a00;
    }

    .up-btn-primary {
        background: linear-gradient(135deg, #ff7a00, #ff9f1c);
        border-color: transparent;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(255, 122, 0, 0.26);
    }

    .up-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(255, 122, 0, 0.34);
    }

    .up-btn-danger:hover {
        border-color: #dc3545;
        color: #dc3545;
    }

    /* Two-column layout */
    .up-grid {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Left Avatar Card */
    .up-left-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        padding: 24px 22px;
        position: sticky;
        top: 24px;
    }

    .up-avatar-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px 14px;
        border-radius: 16px;
        background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
        border: 1px solid #ffedd5;
        margin-bottom: 18px;
    }

    .avatar-container {
        position: relative;
        width: 108px;
        height: 108px;
        margin-bottom: 14px;
    }

    .avatar-preview {
        width: 108px;
        height: 108px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2.5px #ff8a00, 0 10px 22px rgba(255, 138, 0, 0.18);
        overflow: hidden;
        background: #ff8a00;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-edit {
        position: absolute;
        right: 2px;
        bottom: 2px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #111827;
        color: #ffffff;
        border: 2px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.85rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: background 0.2s ease;
    }

    .avatar-edit:hover {
        background: #ff7a00;
    }

    .up-student-name {
        font-family: 'Baloo 2', cursive;
        font-size: 1.45rem;
        font-weight: 800;
        color: #111827;
        margin: 0 0 6px;
        text-transform: capitalize;
    }

    .up-id-chip {
        display: inline-block;
        background: #ffffff;
        color: #c2410c;
        border: 1px solid #fed7aa;
        padding: 4px 10px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.72rem;
        font-weight: 700;
        word-break: break-word;
    }

    .upload-text {
        font-size: 0.84rem;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 10px;
        text-align: center;
    }

    .avatar-options {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .avatar-option {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: transform 0.18s ease, border-color 0.18s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .avatar-option:hover {
        transform: translateY(-2px) scale(1.05);
    }

    .avatar-option.selected {
        border-color: #111827;
    }

    .avatar-option i {
        font-size: 1.4rem;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }

    /* Right Cards */
    .up-right-col {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    .up-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        padding: 24px 26px;
    }

    .up-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .up-card-head h2 {
        font-family: 'Baloo 2', cursive;
        font-size: 1.35rem;
        font-weight: 800;
        color: #111827;
        margin: 0;
    }

    .up-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .up-label {
        display: block;
        font-size: 0.84rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .up-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 11px;
        font-size: 0.93rem;
        color: #111827;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .up-input:focus {
        border-color: #ff8a00;
        box-shadow: 0 0 0 3px rgba(255, 138, 0, 0.16);
        outline: none;
    }

    .up-input[readonly] {
        background: #f8fafc;
        color: #64748b;
    }

    /* Interests Pills */
    .interests-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .interest-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 999px;
        border: 1.5px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        user-select: none;
        transition: all 0.18s ease;
    }

    .interest-item:hover {
        border-color: #ff8a00;
        color: #ff8a00;
    }

    .interest-item.selected {
        background: #fff7ed;
        border-color: #ff8a00;
        color: #c2410c;
    }

    .interest-item .check-icon {
        font-size: 0.78rem;
        color: #ff7a00;
    }

    @media (max-width: 991.98px) {
        .up-grid {
            grid-template-columns: 1fr;
        }

        .up-left-card {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .up-form-grid {
            grid-template-columns: 1fr;
        }

        .up-card,
        .up-left-card {
            padding: 20px 18px;
        }
    }
</style>

@section('content')
@php
    $student = Auth::guard('student')->user();
@endphp

<div class="up-container">
    <!-- Top Bar -->
    <div class="up-topbar">
        <div class="up-crumb">
            <a href="{{ route('student.student-profile') }}">My Profile</a>
            <span>/</span>
            <span class="current">Update Profile</span>
        </div>

        <div class="up-actions">
            <a href="{{ route('student.student-profile') }}" class="up-btn">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </a>
            <a href="{{ route('student.student-logout') }}" class="up-btn up-btn-danger">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </div>

    <div class="up-grid">
        <!-- Left Sidebar: Avatar & Fun Icons -->
        <aside class="up-left-card">
            <form id="profileForm" action="{{ route('student.profile-image.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="up-avatar-box">
                    <div class="avatar-container">
                        <div class="avatar-preview">
                            @if ($profile->profile_image)
                                <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="Profile Image">
                            @elseif($profile->profile_icon)
                                <i class="{{ $profile->profile_icon }}" style="font-size: 2.5rem; color: #ffffff;"></i>
                            @else
                                <img src="{{ asset('img/profile.png') }}" alt="Profile Image">
                            @endif
                        </div>
                        <label class="avatar-edit" for="avatar-upload" title="Upload Photo">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="file" id="avatar-upload" name="profile_image" accept="image/*" style="display: none;">
                        <input type="hidden" name="profile_icon" id="profile_icon" value="">
                    </div>

                    <h1 class="up-student-name">{{ $student->student_name }}</h1>
                    <span class="up-id-chip">{{ $student->student_id }}</span>
                </div>

                <p class="upload-text">Or choose a fun avatar icon:</p>
                <div class="avatar-options">
                    <div class="avatar-option" title="Astronaut">
                        <i class="fas fa-user-astronaut" style="background: linear-gradient(45deg, #ffc857, #ff8a00);"></i>
                    </div>
                    <div class="avatar-option" title="Robot">
                        <i class="fas fa-robot" style="background: linear-gradient(45deg, #60c2ff, #7ef6b5);"></i>
                    </div>
                    <div class="avatar-option" title="Cat">
                        <i class="fas fa-cat" style="background: linear-gradient(45deg, #ff7aa2, #ffb98a);"></i>
                    </div>
                    <div class="avatar-option" title="Dragon">
                        <i class="fas fa-dragon" style="background: linear-gradient(45deg, #a78bfa, #60c2ff);"></i>
                    </div>
                    <div class="avatar-option" title="Wizard">
                        <i class="fas fa-hat-wizard" style="background: linear-gradient(45deg, #7ef6b5, #60c2ff);"></i>
                    </div>
                </div>
            </form>
        </aside>

        <!-- Right Workspace -->
        <main class="up-right-col">
            <!-- Card 1: Basic Info -->
            <div class="up-card">
                <form action="{{ route('student.profile-name.update') }}" method="POST">
                    @csrf
                    <input type="hidden" value="{{ $student->id }}" name="id">

                    <div class="up-card-head">
                        <h2>Basic Information</h2>
                        <button type="submit" class="up-btn up-btn-primary">
                            Save Changes
                        </button>
                    </div>

                    <div class="up-form-grid">
                        <div>
                            <label class="up-label" for="class">Class &amp; Board</label>
                            <input
                                type="text"
                                id="class"
                                class="up-input"
                                value="{{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}"
                                readonly />
                        </div>

                        <div>
                            <label class="up-label" for="student_name">Your Full Name</label>
                            <input
                                type="text"
                                id="student_name"
                                name="student_name"
                                class="up-input"
                                placeholder="Enter your name"
                                value="{{ $student->student_name }}"
                                required />
                        </div>
                    </div>
                </form>
            </div>

            <!-- Card 2: Interests -->
            <div class="up-card">
                <form action="{{ route('student.profile-interest.update', $profile->id) }}" method="POST">
                    @csrf
                    <div class="up-card-head">
                        <h2>Your Interests</h2>
                        <button type="submit" class="up-btn up-btn-primary">
                            Save Interests
                        </button>
                    </div>

                    <p class="text-muted small mb-3">
                        Select the subjects and activities you enjoy learning about:
                    </p>

                    @php
                        $selectedInterests = json_decode($profile->interest_in, true) ?? [];
                        $allInterests = [
                            'Mathematics', 'Science', 'Art & Drawing', 'Reading', 'Coding', 'Music', 'History', 'Geography',
                            'Physics', 'Chemistry', 'Biology', 'English Literature', 'Hindi', 'Sanskrit', 'Drawing & Craft',
                            'Dance (Classical)', 'Dance (Western)', 'Photography', 'Chess', 'Cricket', 'Football', 'Basketball',
                            'Robotics & AI', 'Gardening', 'Yoga & Meditation', 'Debate & Public Speaking', 'Storytelling',
                            'Vocal Music', 'Instrumental Music', 'Photography & Videography', 'Cooking', 'Magic & Tricks',
                            'Science Experiments', 'Languages (French, Spanish, etc.)', 'Environment & Nature'
                        ];
                    @endphp

                    <div class="interests-container">
                        @foreach ($allInterests as $interest)
                            <div class="interest-item {{ in_array($interest, $selectedInterests) ? 'selected' : '' }}">
                                <span>{{ $interest }}</span>
                                <i class="fas fa-check check-icon" style="display: {{ in_array($interest, $selectedInterests) ? 'inline-block' : 'none' }};"></i>
                            </div>
                        @endforeach
                    </div>

                    <div id="hidden-interests"></div>
                </form>
            </div>

            <!-- Card 3: Security -->
            <div class="up-card">
                <form action="{{ route('student.profile-password.update') }}" method="POST">
                    @csrf
                    <div class="up-card-head">
                        <h2>Security &amp; Password</h2>
                        <button type="submit" class="up-btn up-btn-primary">
                            Update Password
                        </button>
                    </div>

                    <div class="up-form-grid">
                        <div style="grid-column: 1 / -1;">
                            <label class="up-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="up-input"
                                value="{{ $student->email }}"
                                readonly />
                        </div>

                        <div>
                            <label class="up-label">New Password</label>
                            <input
                                type="password"
                                name="password"
                                class="up-input"
                                placeholder="Set New Password"
                                value="{{ old('password') }}" />
                        </div>

                        <div>
                            <label class="up-label">Confirm Password</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="up-input"
                                placeholder="Confirm Password" />
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script>
    const avatarOptions = document.querySelectorAll(".avatar-option");
    const avatarPreview = document.querySelector(".avatar-preview");
    const profileIconInput = document.getElementById("profile_icon");
    const profileForm = document.getElementById("profileForm");
    const avatarUpload = document.getElementById("avatar-upload");

    // Avatar icon click
    avatarOptions.forEach(option => {
        option.addEventListener("click", function() {
            avatarOptions.forEach(opt => opt.classList.remove("selected"));
            this.classList.add("selected");

            const icon = this.querySelector("i").cloneNode(true);
            icon.style.fontSize = "2.5rem";
            avatarPreview.innerHTML = "";
            avatarPreview.appendChild(icon);

            profileIconInput.value = this.querySelector("i").className;
            avatarUpload.value = '';
            profileForm.submit();
        });
    });

    // Image upload change
    avatarUpload.addEventListener("change", function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                avatarPreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
            reader.readAsDataURL(this.files[0]);

            avatarOptions.forEach(opt => opt.classList.remove("selected"));
            profileIconInput.value = '';
            profileForm.submit();
        }
    });

    // Interest selection
    const interestItems = document.querySelectorAll(".interest-item");
    const hiddenContainer = document.getElementById("hidden-interests");

    function updateHiddenInputs() {
        hiddenContainer.innerHTML = "";
        interestItems.forEach((item) => {
            if (item.classList.contains("selected")) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "interest_in[]";
                input.value = item.textContent.trim();
                hiddenContainer.appendChild(input);
            }
        });
    }

    updateHiddenInputs();

    interestItems.forEach((item) => {
        item.addEventListener("click", function() {
            this.classList.toggle("selected");
            const checkIcon = this.querySelector(".check-icon");
            checkIcon.style.display = this.classList.contains("selected") ? "inline-block" : "none";
            updateHiddenInputs();
        });
    });
</script>
@endsection
