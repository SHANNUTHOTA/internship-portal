<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Internship & Project Management Portal</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Framework & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        :root {
            --jakarta: 'Plus Jakarta Sans', sans-serif;
        }
        body {
            font-family: var(--jakarta);
            background: #fdfdff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            display: flex;
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            margin: 20px;
            overflow: hidden;
            position: relative;
        }
        .login-side-visual {
            flex: 1;
            background: var(--gradient-primary);
            color: white;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .login-side-visual::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        .login-side-visual::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
        }
        .login-form-side {
            flex: 1;
            padding: 60px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            background: #fff;
            color: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .login-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: #0f172a;
            letter-spacing: -1px;
        }
        .login-subtitle {
            color: #64748b;
            margin-bottom: 40px;
            font-size: 1.05rem;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #475569;
            margin-bottom: 8px;
        }
        .input-group-custom {
            position: relative;
            margin-bottom: 24px;
        }
        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: color 0.3s;
            z-index: 10;
        }
        .form-control-custom {
            height: 52px;
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            border-radius: 14px;
            padding-left: 50px;
            font-weight: 500;
            color: #1e293b;
            transition: all 0.3s;
        }
        .form-control-custom:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
            outline: none;
        }
        .form-control-custom:focus + i {
            color: #6366f1;
        }
        .btn-login {
            height: 52px;
            background: #6366f1;
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 15px -3px rgba(99,102,241,0.3);
            margin-top: 10px;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(99,102,241,0.4);
            background: #4f46e5;
        }
        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            z-index: 10;
            border: none;
            background: none;
            padding: 0;
            transition: all 0.3s;
        }
        .password-toggle:hover {
            color: #6366f1;
        }
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .form-check-input:checked {
            background-color: #6366f1;
            border-color: #6366f1;
        }
        .link-accent {
            color: #6366f1;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
        }
        .link-accent:hover {
            color: #4f46e5;
            text-decoration: underline;
        }
        .demo-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            font-size: 0.85rem;
            color: #fff;
            margin-bottom: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .demo-pill:hover {
            background: rgba(255,255,255,0.2);
        }
        .login-side-visual h2 {
            font-weight: 800;
            font-size: 2.8rem;
            line-height: 1.1;
            margin-top: 20px;
            margin-bottom: 20px;
            letter-spacing: -2px;
        }
        .login-side-visual p {
            opacity: 0.9;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        @media (max-width: 991px) {
            .login-side-visual {
                display: none;
            }
            .login-wrapper {
                max-width: 500px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper animate__animated animate__fadeInUp">
        <div class="login-side-visual">
            <div class="brand-logo">
                <i class="fas fa-rocket"></i>
            </div>
            <h2>Unlock Your <br>Career Growth.</h2>
            <p>Welcome to the premium management portal. Track internships, manage projects, and achieve your goals with our state-of-the-art interface.</p>
            
            <div class="mt-auto">
                <h6 class="mb-3 text-uppercase small fw-bold opacity-75">Quick Start Demo</h6>
                <div class="demo-pill" onclick="fillCreds('admin@portal.com', 'admin123')">
                    <i class="fas fa-user-shield me-2"></i> Admin Mode
                </div>
                <div class="demo-pill" onclick="fillCreds('faculty@portal.com', 'faculty123')">
                    <i class="fas fa-chalkboard-teacher me-2"></i> Faculty View
                </div>
                <div class="demo-pill" onclick="fillCreds('student@portal.com', 'student123')">
                    <i class="fas fa-user-graduate me-2"></i> Student Access
                </div>
            </div>
        </div>

        <div class="login-form-side">
            <?php
            session_start();
            if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 px-4 py-3 animate__animated animate__shakeX">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                        <div><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4 px-4 py-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-3 fa-lg"></i>
                        <div><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <h1 class="login-title">Sign In</h1>
            <p class="login-subtitle">Please enter your details to access your portal</p>

            <form action="auth/login_process.php" method="POST" id="loginForm">
                <div class="mb-4">
                    <label class="form-label">Work Email</label>
                    <div class="input-group-custom">
                        <input type="email" class="form-control form-control-custom" id="email" name="email" 
                               placeholder="name@company.com" required>
                        <i class="fas fa-at"></i>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Secure Password</label>
                    <div class="input-group-custom">
                        <input type="password" class="form-control form-control-custom" id="password" name="password" 
                               placeholder="••••••••" required>
                        <i class="fas fa-shield-alt"></i>
                        <button class="password-toggle" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-forgot">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input shadow-none" id="remember" name="remember">
                        <label class="form-check-label text-muted" for="remember">Keep me signed in</label>
                    </div>
                    <a href="forgot-password.php" class="link-accent">Forgot?</a>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-4">
                    <span class="d-flex align-items-center justify-content-center">
                        Secure Login <i class="fas fa-arrow-right ms-2 small"></i>
                    </span>
                </button>

                <div class="text-center">
                    <p class="text-muted small mb-0">New to the platform? 
                        <a href="register.php" class="link-accent">Create an account</a>
                    </p>
                </div>
            </form>

            <div class="mt-5 pt-4 text-center border-top">
                <a href="index.php" class="text-muted text-decoration-none small">
                    <i class="fas fa-chevron-left me-1 small"></i> Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <!-- Background Decoration -->
    <div style="position: fixed; top: 10%; right: -5%; width: 400px; height: 400px; background: rgba(99,102,241,0.03); border-radius: 50%; z-index: -1;"></div>
    <div style="position: fixed; bottom: -10%; left: -5%; width: 500px; height: 500px; background: rgba(99,102,241,0.05); border-radius: 50%; z-index: -1;"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function fillCreds(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
