<?php
// Fetch real-time statistics from database
require_once 'config/config.php';

try {
    $conn = getDBConnection();
    
    // Get active students count (only approved users who are students)
    $stmt = $conn->query("
        SELECT COUNT(*) 
        FROM students s 
        INNER JOIN users u ON s.user_id = u.id 
        WHERE s.status = 'active' AND u.status = 'active' AND u.approval_status = 'approved'
    ");
    $activeStudents = $stmt->fetchColumn();
    
    // Get completed projects count
    $stmt = $conn->query("SELECT COUNT(*) FROM projects WHERE status = 'completed'");
    $completedProjects = $stmt->fetchColumn();
    
    // Get faculty members count (only approved users who are faculty)
    $stmt = $conn->query("
        SELECT COUNT(*) 
        FROM faculty f 
        INNER JOIN users u ON f.user_id = u.id 
        WHERE u.status = 'active' AND u.approval_status = 'approved'
    ");
    $facultyCount = $stmt->fetchColumn();
    
    // Calculate success rate (completed projects / total projects * 100)
    $stmt = $conn->query("SELECT COUNT(*) FROM projects WHERE status IN ('completed', 'approved', 'in_progress')");
    $totalProjects = $stmt->fetchColumn();
    
    // If no completed projects yet, show total projects as success metric
    if ($completedProjects == 0 && $totalProjects > 0) {
        $successRate = 100; // All active projects are "on track"
    } else {
        $successRate = $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100) : 95;
    }
    
} catch (PDOException $e) {
    // Fallback to default values if database connection fails
    // Log error for debugging
    error_log("Database error in index.php: " . $e->getMessage());
    $activeStudents = 500;
    $completedProjects = 150;
    $facultyCount = 50;
    $successRate = 95;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship & Project Management Portal - Streamline Your Academic Journey</title>
    <meta name="description" content="Enterprise-grade platform for managing internships and academic projects with comprehensive tracking, evaluations, and collaboration tools.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #64748b;
            --accent: #0ea5e9;
            --success: #22c55e;
            --dark: #0f172a;
            --light: #f8fafc;
            --border: #e2e8f0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Professional Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand i {
            font-size: 1.8rem;
            color: var(--primary);
        }
        
        .nav-link {
            color: var(--secondary) !important;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        /* Hero Section */
        .hero {
            padding: 140px 0 80px;
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            top: -250px;
            right: -100px;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        
        .hero .highlight {
            color: var(--primary);
            position: relative;
        }
        
        .hero p.lead {
            font-size: 1.25rem;
            color: var(--secondary);
            margin-bottom: 2rem;
            max-width: 600px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .hero-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1.05rem;
            border-radius: 10px;
        }
        
        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .hero-stat {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--secondary);
            font-size: 0.95rem;
        }
        
        .hero-stat i {
            color: var(--success);
        }
        
        /* Stats Section */
        .stats {
            background: white;
            padding: 3rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-top: -50px;
            position: relative;
            z-index: 3;
            border-radius: 16px;
        }
        
        .stat-item {
            text-align: center;
            padding: 1.5rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.95rem;
            color: var(--secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Section Styles */
        section {
            padding: 80px 0;
        }
        
        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 4rem;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .section-header p {
            font-size: 1.15rem;
            color: var(--secondary);
        }
        
        /* Feature Cards */
        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }
        
        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: var(--secondary);
            line-height: 1.7;
            margin: 0;
        }
        
        /* Process Steps */
        .process-step {
            text-align: center;
            position: relative;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 2;
        }
        
        .process-step h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }
        
        .process-step p {
            color: var(--secondary);
            line-height: 1.6;
        }
        
        /* Role Cards */
        .role-card {
            background: white;
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .role-card:hover {
            border-color: var(--primary);
            box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15);
            transform: translateY(-5px);
        }
        
        .role-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }
        
        .role-card h3 {
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1.5rem;
        }
        
        .role-feature {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        
        .role-feature:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .role-feature i {
            color: var(--success);
            margin-top: 0.25rem;
        }
        
        .role-feature span {
            color: var(--secondary);
            line-height: 1.5;
        }
        
        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -100px;
        }
        
        .cta h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        
        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            position: relative;
            z-index: 2;
        }
        
        .cta .btn {
            position: relative;
            z-index: 2;
        }
        
        /* Footer */
        .footer {
            background: var(--dark);
            color: #94a3b8;
            padding: 4rem 0 2rem;
        }
        
        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }
        
        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .footer-link:hover {
            color: white;
            padding-left: 8px;
        }
        
        .social-links a {
            display: inline-flex;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            align-items: center;
            justify-content: center;
            margin-right: 0.5rem;
            color: white;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 3rem;
            padding-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p.lead {
                font-size: 1.1rem;
            }
            
            .section-header h2 {
                font-size: 2rem;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 1rem;
            }
            
            .stats {
                margin-top: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Professional Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap"></i>
                <span>Academic Portal</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#process">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#roles">For Teams</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="login.php" class="btn btn-outline-primary me-2">Sign In</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a href="register.php" class="btn btn-primary">Get Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>Modern Platform for <span class="highlight">Academic Excellence</span></h1>
                    <p class="lead">Comprehensive internship and project management system designed for educational institutions. Streamline workflows, enhance collaboration, and achieve better outcomes.</p>
                    <div class="hero-buttons">
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-rocket me-2"></i>Start Free Trial
                        </a>
                        <a href="#features" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-play-circle me-2"></i>Watch Demo
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $activeStudents; ?>+ Active Students</span>
                        </div>
                        <div class="hero-stat">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $completedProjects; ?>+ Projects Managed</span>
                        </div>
                        <div class="hero-stat">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $successRate; ?>% Success Rate</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&h=600&fit=crop" alt="Team Collaboration" class="img-fluid rounded" style="box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number counter" data-target="<?php echo $activeStudents; ?>">0</div>
                        <div class="stat-label">Active Students</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number counter" data-target="<?php echo $completedProjects; ?>">0</div>
                        <div class="stat-label">Projects Completed</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number counter" data-target="<?php echo $facultyCount; ?>">0</div>
                        <div class="stat-label">Faculty Members</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number"><span class="counter" data-target="<?php echo $successRate; ?>">0</span>%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" style="background: var(--light);">
        <div class="container">
            <div class="section-header">
                <h2>Comprehensive Feature Set</h2>
                <p>Everything you need to manage internships and academic projects efficiently in one integrated platform.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <h3>Project Management</h3>
                        <p>Create, organize, and track projects with intuitive tools. Set milestones, manage deadlines, and monitor progress in real-time.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Analytics Dashboard</h3>
                        <p>Gain insights with comprehensive analytics. Track performance metrics, visualize progress, and make data-driven decisions.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3>Evaluation System</h3>
                        <p>Structured evaluation framework with detailed rubrics, automated scoring, and comprehensive feedback mechanisms.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Team Collaboration</h3>
                        <p>Seamless collaboration between students, faculty, and mentors. Share documents, communicate, and work together effectively.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h3>Smart Notifications</h3>
                        <p>Stay informed with intelligent notification system. Get alerts for deadlines, approvals, submissions, and important updates.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3>Document Management</h3>
                        <p>Secure cloud storage with version control. Upload, organize, and access documents anytime, anywhere with complete security.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process">
        <div class="container">
            <div class="section-header">
                <h2>Simple, Efficient Process</h2>
                <p>Get started in minutes with our streamlined workflow designed for maximum efficiency.</p>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h3>Create Account</h3>
                        <p>Sign up with your institutional email. Choose your role and complete your profile in minutes.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h3>Submit Proposal</h3>
                        <p>Students submit project proposals. Administrators review and assign appropriate faculty mentors.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h3>Track Progress</h3>
                        <p>Monitor milestones, submit regular updates, and collaborate with mentors throughout the project.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h3>Complete & Evaluate</h3>
                        <p>Receive comprehensive evaluations, feedback, and certificates upon successful completion.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section id="roles" style="background: var(--light);">
        <div class="container">
            <div class="section-header">
                <h2>Built for Your Entire Team</h2>
                <p>Tailored experiences and powerful tools for students, faculty, and administrators.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="role-card">
                        <div class="role-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h3>For Students</h3>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Browse and apply for internship opportunities</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Submit and track project proposals</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Upload progress reports and documentation</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>View evaluations and receive feedback</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Manage all submissions in one place</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="role-card">
                        <div class="role-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3>For Faculty</h3>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Review and approve project proposals</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Monitor student progress in real-time</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Conduct comprehensive evaluations</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Schedule and manage review sessions</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Generate detailed performance reports</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="role-card">
                        <div class="role-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3>For Administrators</h3>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Manage users and permissions</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Post internship opportunities</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Access system-wide analytics</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Configure system settings and workflows</span>
                        </div>
                        <div class="role-feature">
                            <i class="fas fa-check"></i>
                            <span>Broadcast announcements and updates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Transform Your Academic Experience?</h2>
            <p>Join hundreds of institutions already using our platform to streamline their academic programs.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="register.php" class="btn btn-light btn-lg">
                    <i class="fas fa-rocket me-2"></i>Get Started Free
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In Now
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="fas fa-graduation-cap me-2"></i>Academic Portal</h5>
                    <p class="mb-3">Empowering educational institutions with comprehensive tools for managing internships and academic projects.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h5>Platform</h5>
                    <a href="#features" class="footer-link">Features</a>
                    <a href="#process" class="footer-link">How It Works</a>
                    <a href="#roles" class="footer-link">For Teams</a>
                    <a href="#" class="footer-link">Pricing</a>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h5>Resources</h5>
                    <a href="#" class="footer-link">Documentation</a>
                    <a href="#" class="footer-link">Help Center</a>
                    <a href="#" class="footer-link">Community</a>
                    <a href="#" class="footer-link">Blog</a>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h5>Account</h5>
                    <a href="login.php" class="footer-link">Login</a>
                    <a href="register.php" class="footer-link">Register</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5>Contact</h5>
                    <p class="mb-2" style="font-size: 0.95rem;">
                        <i class="fas fa-envelope me-2"></i>admin@portal.com
                    </p>
                    <p class="mb-2" style="font-size: 0.95rem;">
                        <i class="fas fa-phone me-2"></i>+91 1234567890
                    </p>
                    <p class="mb-0" style="font-size: 0.95rem;">
                        <i class="fas fa-map-marker-alt me-2"></i>Your City, India
                    </p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 Academic Portal. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">
                            Made with <i class="fas fa-heart" style="color: #ef4444;"></i> for Education
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                let count = 0;
                
                const updateCount = () => {
                    const increment = target / speed;
                    
                    if(count < target) {
                        count += increment;
                        counter.innerText = Math.ceil(count);
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target;
                    }
                };
                
                updateCount();
            });
        }
        
        // Intersection Observer for counter animation
        const statsSection = document.querySelector('.stats');
        if (statsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(statsSection);
        }
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const offsetTop = target.offsetTop - 80; // Account for fixed navbar
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
        
        // Add fade-in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe elements for fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            const elementsToAnimate = document.querySelectorAll('.feature-card, .process-step, .role-card');
            
            elementsToAnimate.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                fadeObserver.observe(el);
            });
        });
    </script>
</body>
</html>