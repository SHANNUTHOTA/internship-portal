<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Internship & Project Management Portal</title>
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
        }
        .login-wrapper {
            width: 100%;
            max-width: 1200px;
            min-height: 800px;
            display: flex;
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            margin: 40px 20px;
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
        .login-form-side {
            flex: 1.5;
            padding: 60px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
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
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-control-custom {
            height: 50px;
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 0 20px;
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
        .form-select-custom {
            height: 50px;
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 0 20px;
            font-weight: 500;
            cursor: pointer;
        }
        .role-selector {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 16px;
        }
        .role-option {
            flex: 1;
            text-align: center;
        }
        .role-option input {
            display: none;
        }
        .role-label {
            display: block;
            padding: 12px;
            background: transparent;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s;
        }
        .role-option input:checked + .role-label {
            background: #fff;
            color: #6366f1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .section-header {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 25px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-header::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f1f5f9;
        }
        .btn-register {
            height: 54px;
            background: #6366f1;
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            box-shadow: 0 10px 15px -3px rgba(99,102,241,0.3);
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(99,102,241,0.4);
            background: #4f46e5;
        }
        .link-accent {
            color: #6366f1;
            font-weight: 700;
            text-decoration: none;
        }
        .visual-logo {
            font-size: 3rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        @media (max-width: 991px) {
            .login-side-visual { display: none; }
            .login-wrapper { max-width: 700px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper animate__animated animate__fadeIn">
        <div class="login-side-visual">
            <div class="visual-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 class="fw-800 display-4 mb-4">Join Our <br>Community.</h2>
            <p class="lead opacity-75">Scale your career with the most advanced internship and project management ecosystem. Collaborative, transparent, and built for excellence.</p>
            
            <div class="mt-auto d-flex gap-4">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 fw-bold me-2">500+</h4>
                    <span class="small opacity-75">Active Students</span>
                </div>
                <div class="d-flex align-items-center border-start ps-4">
                    <h4 class="mb-0 fw-bold me-2">50+</h4>
                    <span class="small opacity-75">Faculty Mentors</span>
                </div>
            </div>
        </div>

        <div class="login-form-side">
            <?php
            session_start();
            if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <h1 class="login-title">Create Account</h1>
            <p class="login-subtitle">Join us to start managing your academic journey</p>

            <form action="auth/register_process.php" method="POST" id="registerForm">
                <div class="role-selector">
                    <div class="role-option">
                        <input type="radio" name="role" id="roleStudent" value="student" checked>
                        <label class="role-label" for="roleStudent">
                            <i class="fas fa-user-graduate me-2"></i>Student
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" name="role" id="roleFaculty" value="faculty">
                        <label class="role-label" for="roleFaculty">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Faculty
                        </label>
                    </div>
                </div>

                <div class="section-header">BASIC INFORMATION</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control form-control-custom" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control form-control-custom" name="email" placeholder="john@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control form-control-custom" name="phone" placeholder="+91 98765 43210" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department</label>
                        <select class="form-select form-control-custom" name="department" required>
                            <option value="">Select Dept</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Mechanical">Mechanical</option>
                            <option value="Civil">Civil</option>
                            <option value="Electrical">Electrical</option>
                        </select>
                    </div>
                </div>

                <div id="studentFields">
                    <div class="section-header">ACADEMIC DETAILS</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Roll Number</label>
                            <input type="text" class="form-control form-control-custom" id="rollNumber" name="roll_number" placeholder="CS2021001" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Year</label>
                            <select class="form-select form-control-custom" id="year" name="year" required>
                                <option value="1">1st</option>
                                <option value="2">2nd</option>
                                <option value="3">3rd</option>
                                <option value="4">4th</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sem</label>
                            <select class="form-select form-control-custom" id="semester" name="semester" required>
                                <?php for($i=1;$i<=8;$i++) echo "<option value='$i'>$i</option>"; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="facultyFields" style="display: none;">
                    <div class="section-header">FACULTY DETAILS</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" class="form-control form-control-custom" id="employeeId" name="employee_id" placeholder="FAC1001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" class="form-control form-control-custom" id="designation" name="designation" placeholder="Assistant Professor">
                        </div>
                    </div>
                </div>

                <div class="section-header">SECURITY</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm</label>
                        <input type="password" class="form-control form-control-custom" id="confirmPassword" name="confirm_password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label text-muted small" for="terms">
                            I agree to the <a href="#" class="link-accent">Terms of Service</a> and Privacy Policy.
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100 mb-3">
                    Create Secure Account
                </button>

                <div class="text-center">
                    <p class="text-muted small">Already a member? <a href="login.php" class="link-accent">Sign In</a></p>
                </div>
            </form>
            
            <div class="mt-4 pt-4 text-center border-top">
                <a href="index.php" class="text-muted text-decoration-none small">
                    <i class="fas fa-chevron-left me-1 small"></i> Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.querySelectorAll('input[name="role"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const isStudent = this.value === 'student';
                $('#studentFields').toggle(isStudent);
                $('#facultyFields').toggle(!isStudent);
                
                $('#rollNumber, #year, #semester').prop('required', isStudent);
                $('#employeeId, #designation').prop('required', !isStudent);
            });
        });

        $('#registerForm').on('submit', function(e) {
            if ($('#password').val() !== $('#confirmPassword').val()) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });
    </script>
</body>
</html>
