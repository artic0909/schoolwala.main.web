<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Schoolwala — Create Student Account</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="icon" type="image/x-icon" href="{{ asset('logofav.png') }}" />
    <style>
        :root {
            --sw-accent: #ff8a00;
            --sw-accent-dark: #e67300;
            --sw-sun: #ffc857;
            --sw-text: #1f2937;
            --sw-muted: #6b7280;
            --sw-border: #e5e7eb;
            --sw-bg: #fffbf6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at top right, #fff3e0 0%, var(--sw-bg) 45%, #ffffff 100%);
            color: var(--sw-text);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 14px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1120px;
        }

        .register-card {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 20px 50px rgba(18, 38, 63, 0.1);
            overflow: hidden;
            display: grid;
            grid-template-columns: 380px 1fr;
            border: 1px solid rgba(255, 138, 0, 0.12);
        }

        /* Left Brand Panel */
        .register-sidebar {
            background: linear-gradient(145deg, var(--sw-accent) 0%, #ff9f2e 55%, var(--sw-sun) 100%);
            color: #ffffff;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-sidebar::before,
        .register-sidebar::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        .register-sidebar::before {
            width: 220px;
            height: 220px;
            top: -70px;
            right: -70px;
        }

        .register-sidebar::after {
            width: 160px;
            height: 160px;
            bottom: -50px;
            left: -50px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .sidebar-brand img {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            padding: 5px;
            object-fit: contain;
        }

        .sidebar-brand span {
            font-family: 'Baloo 2', cursive;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .sidebar-copy {
            position: relative;
            z-index: 1;
            margin: 28px 0;
        }

        .sidebar-copy h2 {
            font-family: 'Baloo 2', cursive;
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .sidebar-copy p {
            font-size: 0.95rem;
            opacity: 0.94;
            line-height: 1.55;
            margin-bottom: 24px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(4px);
            padding: 12px 14px;
            border-radius: 12px;
        }

        .feature-item i {
            font-size: 1.15rem;
            margin-top: 2px;
        }

        .feature-item strong {
            display: block;
            font-size: 0.92rem;
            margin-bottom: 2px;
        }

        .feature-item span {
            font-size: 0.82rem;
            opacity: 0.9;
        }

        .sidebar-footer {
            position: relative;
            z-index: 1;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        /* Right Form Panel */
        .register-main {
            padding: 36px 40px;
        }

        .form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-header h1 {
            font-family: 'Baloo 2', cursive;
            font-size: 1.85rem;
            font-weight: 800;
            margin: 0;
            color: var(--sw-text);
        }

        .form-header p {
            margin: 2px 0 0;
            color: var(--sw-muted);
            font-size: 0.92rem;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mobile-brand img {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #fff3e0;
            padding: 4px;
            object-fit: contain;
        }

        .mobile-brand span {
            font-family: 'Baloo 2', cursive;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--sw-accent);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border: 1.5px solid var(--sw-border);
            border-radius: 11px;
            padding: 10px 14px;
            font-size: 0.94rem;
            color: var(--sw-text);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--sw-accent);
            box-shadow: 0 0 0 3px rgba(255, 138, 0, 0.16);
            outline: none;
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle .form-control {
            padding-right: 44px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--sw-muted);
            cursor: pointer;
            padding: 4px;
            line-height: 1;
        }

        .btn-register {
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--sw-accent), var(--sw-accent-dark));
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.2px;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 8px 20px rgba(255, 138, 0, 0.28);
        }

        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(255, 138, 0, 0.35);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.92rem;
            color: var(--sw-muted);
        }

        .login-link a {
            color: var(--sw-accent-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .custom-success-popup,
        .custom-error-popup {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 20px;
            border-radius: 10px;
            color: #ffffff;
            z-index: 9999;
            font-size: 0.92rem;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
            animation: fadeInOut 4s ease-in-out forwards;
        }

        .custom-success-popup {
            background-color: #198754;
        }

        .custom-error-popup {
            background-color: #dc3545;
        }

        @keyframes fadeInOut {
            0% {
                opacity: 0;
                transform: translateY(-10px);
            }
            10% {
                opacity: 1;
                transform: translateY(0);
            }
            90% {
                opacity: 1;
            }
            100% {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        /* Tablet & Mobile Responsiveness */
        @media (max-width: 991.98px) {
            .register-card {
                grid-template-columns: 1fr;
                max-width: 720px;
                margin: 0 auto;
            }

            .register-sidebar {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .register-main {
                padding: 28px 24px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding: 14px 10px;
            }

            .register-card {
                border-radius: 16px;
            }

            .register-main {
                padding: 22px 16px;
            }

            .form-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="register-wrapper">
        <div class="register-card">
            <!-- Left Sidebar -->
            <aside class="register-sidebar">
                <div>
                    <div class="sidebar-brand">
                        <img src="{{ asset('img/logo.png') }}" alt="Schoolwala" />
                        <span>Schoolwala</span>
                    </div>

                    <div class="sidebar-copy">
                        <h2>Start your child's fun learning journey!</h2>
                        <p>
                            Board-aligned video lessons, practice tests, and smart progress tracking designed for every student.
                        </p>

                        <div class="feature-list">
                            <div class="feature-item">
                                <div>
                                    <strong>Board &amp; Class Wise</strong>
                                    <span>Tailored syllabus for WBBSE, CBSE, ICSE &amp; more</span>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div>
                                    <strong>Personalized Learning</strong>
                                    <span>Learn at your child's comfortable pace</span>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div>
                                    <strong>Practice &amp; Progress</strong>
                                    <span>Chapter tests, notes &amp; instant score tracking</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-footer">
                    &copy; {{ date('Y') }} Schoolwala. Education For All.
                </div>
            </aside>

            <!-- Right Form Panel -->
            <main class="register-main">
                <div class="mobile-brand">
                    <img src="{{ asset('img/logo.png') }}" alt="Schoolwala" />
                    <span>Schoolwala</span>
                </div>

                <div class="form-header">
                    <div>
                        <h1>Create Student Account</h1>
                        <p>Fill in the details below to join the Schoolwala community</p>
                    </div>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        Home
                    </a>
                </div>

                <form id="signupForm" action="{{ route('student.student-register.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <!-- Student's Name -->
                        <div class="col-md-6">
                            <label class="form-label">Student's Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter Student's Name"
                                name="student_name"
                                value="{{ old('student_name') }}"
                                required />
                        </div>

                        <!-- Parent's Name -->
                        <div class="col-md-6">
                            <label class="form-label">Parent's Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter Parent's Name"
                                name="parent_name"
                                value="{{ old('parent_name') }}"
                                required />
                        </div>

                        <!-- Email Address -->
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                class="form-control"
                                placeholder="your@email.com"
                                name="email"
                                value="{{ old('email') }}"
                                required />
                        </div>

                        <!-- Mobile Number -->
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                            <input
                                type="tel"
                                class="form-control"
                                placeholder="10-digit mobile number"
                                value="{{ old('mobile') }}"
                                name="mobile"
                                required />
                        </div>

                        <!-- Select Board -->
                        <div class="col-md-6">
                            <label for="board_id" class="form-label">Select Board <span class="text-danger">*</span></label>
                            <select id="board_id" class="form-select" required>
                                <option value="">Choose Board</option>
                                @foreach ($boards as $board)
                                <option value="{{ $board->id }}">{{ $board->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select Class -->
                        <div class="col-md-6">
                            <label for="class_id" class="form-label">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-select" required>
                                <option value="">Choose Class</option>
                                @foreach ($classes as $class)
                                <option
                                    value="{{ $class->id }}"
                                    data-board-id="{{ $class->board_id ?? 'none' }}"
                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Student's Age -->
                        <div class="col-md-4">
                            <label class="form-label">Student's Age <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                min="3"
                                max="30"
                                class="form-control"
                                placeholder="Age"
                                name="age"
                                value="{{ old('age') }}"
                                required />
                        </div>

                        <!-- Password -->
                        <div class="col-md-4">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="password-toggle">
                                <input
                                    type="password"
                                    id="passwordInput"
                                    class="form-control"
                                    placeholder="Min 6 characters"
                                    name="password"
                                    value="{{ old('password') }}"
                                    required />
                                <button type="button" class="toggle-password" id="togglePasswordBtn" aria-label="Toggle password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Ground Partner Code -->
                        <div class="col-md-4">
                            <label class="form-label">GP Code (Optional)</label>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="e.g. GPALL001"
                                name="gp_code"
                                value="{{ old('gp_code', request('gp_code')) }}" />
                        </div>

                        <!-- Terms -->
                        <div class="col-12 mt-3">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="terms"
                                    required />
                                <label class="form-check-label small text-muted" for="terms">
                                    I agree to the <a href="{{ url('terms-and-conditions') }}" target="_blank" style="color: var(--sw-accent-dark); font-weight: 600;">Terms &amp; Conditions</a>
                                </label>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn-register">
                                Create Account
                            </button>
                        </div>
                    </div>
                </form>

                <div class="login-link">
                    Already have an account? <a href="{{ url('student-login') }}">Login here</a>
                </div>
            </main>
        </div>
    </div>

    @if (session('success'))
    <div id="successPopup" class="custom-success-popup">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div id="errorPopup" class="custom-error-popup">
        {{ session('error') }}
    </div>
    @elseif ($errors->any())
    <div id="errorPopup" class="custom-error-popup">
        {{ $errors->first() }}
    </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successPopup = document.getElementById('successPopup');
            const errorPopup = document.getElementById('errorPopup');

            if (successPopup) setTimeout(() => successPopup.remove(), 4000);
            if (errorPopup) setTimeout(() => errorPopup.remove(), 4000);

            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('passwordInput');
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function() {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    this.innerHTML = isPassword
                        ? '<i class="fa-regular fa-eye-slash"></i>'
                        : '<i class="fa-regular fa-eye"></i>';
                });
            }

            const boardSelect = document.getElementById('board_id');
            const classSelect = document.getElementById('class_id');
            if (boardSelect && classSelect) {
                function filterClassesByBoard() {
                    const selectedBoard = boardSelect.value;
                    const options = Array.from(classSelect.querySelectorAll('option[data-board-id]'));
                    options.forEach(function(opt) {
                        const match = !selectedBoard || opt.getAttribute('data-board-id') === selectedBoard;
                        opt.hidden = !match;
                        opt.disabled = !match;
                    });
                    const currentSelected = classSelect.options[classSelect.selectedIndex];
                    if (currentSelected && currentSelected.hasAttribute('data-board-id') && currentSelected.disabled) {
                        classSelect.value = '';
                    }
                }
                filterClassesByBoard();
                boardSelect.addEventListener('change', filterClassesByBoard);
            }
        });
    </script>
</body>

</html>
