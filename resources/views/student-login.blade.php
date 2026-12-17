<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Schoolwala — Student Sign In</title>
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

        .login-wrapper {
            width: 100%;
            max-width: 960px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 20px 50px rgba(18, 38, 63, 0.1);
            overflow: hidden;
            display: grid;
            grid-template-columns: 380px 1fr;
            border: 1px solid rgba(255, 138, 0, 0.12);
        }

        /* Left Brand Panel */
        .login-sidebar {
            background: linear-gradient(145deg, var(--sw-accent) 0%, #ff9f2e 55%, var(--sw-sun) 100%);
            color: #ffffff;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-sidebar::before,
        .login-sidebar::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        .login-sidebar::before {
            width: 220px;
            height: 220px;
            top: -70px;
            right: -70px;
        }

        .login-sidebar::after {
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
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(4px);
            padding: 12px 14px;
            border-radius: 12px;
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
        .login-main {
            padding: 40px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-header h1 {
            font-family: 'Baloo 2', cursive;
            font-size: 1.9rem;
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
            margin-bottom: 14px;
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

        .form-control {
            border: 1.5px solid var(--sw-border);
            border-radius: 11px;
            padding: 11px 14px;
            font-size: 0.95rem;
            color: var(--sw-text);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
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

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .forgot-link {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--sw-accent-dark);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(255, 138, 0, 0.35);
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.92rem;
            color: var(--sw-muted);
        }

        .signup-link a {
            color: var(--sw-accent-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .signup-link a:hover {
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
            .login-card {
                grid-template-columns: 1fr;
                max-width: 540px;
                margin: 0 auto;
            }

            .login-sidebar {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .login-main {
                padding: 30px 24px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding: 14px 10px;
            }

            .login-card {
                border-radius: 16px;
            }

            .login-main {
                padding: 24px 18px;
            }

            .form-header h1 {
                font-size: 1.55rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Left Sidebar -->
            <aside class="login-sidebar">
                <div>
                    <div class="sidebar-brand">
                        <img src="{{ asset('img/logo.png') }}" alt="Schoolwala" />
                        <span>Schoolwala</span>
                    </div>

                    <div class="sidebar-copy">
                        <h2>Learning made fun for curious minds!</h2>
                        <p>
                            Join thousands of parents and students who are making learning an adventure every day.
                        </p>

                        <div class="feature-list">
                            <div class="feature-item">
                                <strong>Board &amp; Class Aligned</strong>
                                <span>Access your board's chapters, videos &amp; notes anytime</span>
                            </div>
                            <div class="feature-item">
                                <strong>Interactive Practice Tests</strong>
                                <span>Test your knowledge and track your learning score</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-footer">
                    &copy; {{ date('Y') }} Schoolwala. Education For All.
                </div>
            </aside>

            <!-- Right Form Panel -->
            <main class="login-main">
                <div class="mobile-brand">
                    <img src="{{ asset('img/logo.png') }}" alt="Schoolwala" />
                    <span>Schoolwala</span>
                </div>

                <div class="form-header">
                    <div>
                        <h1>Welcome back!</h1>
                        <p>Sign in to continue your child's learning journey</p>
                    </div>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        Home
                    </a>
                </div>

                <form id="loginForm" action="{{ route('student.student-login.verify') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="emailInput" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                id="emailInput"
                                class="form-control"
                                placeholder="your@email.com"
                                name="email"
                                value="{{ old('email') }}"
                                required />
                        </div>

                        <div class="col-12">
                            <label for="passwordInput" class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="password-toggle">
                                <input
                                    type="password"
                                    id="passwordInput"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    name="password"
                                    value="{{ old('password') }}"
                                    required />
                                <button type="button" class="toggle-password" id="togglePasswordBtn" aria-label="Toggle password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="remember-row">
                                <div class="form-check m-0">
                                    <input type="checkbox" class="form-check-input" id="remember" />
                                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                                </div>
                                <a href="{{ route('student.forget-pass-view') }}" class="forgot-link">Forgot Password?</a>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn-login">
                                Sign In
                            </button>
                        </div>
                    </div>
                </form>

                <div class="signup-link">
                    Don't have an account? <a href="{{ url('student-register') }}">Sign up</a>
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
        });
    </script>
</body>

</html>
