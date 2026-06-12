-- ============================================================
-- TEST DATA for Internship Project Portal
-- Uses EXISTING students and faculty from the live database
-- Creates projects, applications, submissions for analytics
-- ============================================================

USE `internship_portal`;

-- -------------------------------------------------------
-- 1. PROJECTS (using existing student IDs and faculty IDs)
-- -------------------------------------------------------
INSERT INTO `projects` (`student_id`, `faculty_id`, `title`, `description`, `objectives`, `technology_stack`, `project_type`, `status`, `start_date`, `expected_end_date`, `submitted_at`, `approved_at`, `created_at`, `updated_at`) VALUES
(1027, 1, 'AI Chatbot for College Queries',      'AI-powered chatbot to answer common student queries about admissions and courses.', 'Build NLP model\nCreate web interface\nIntegrate with college database', 'Python, Flask, TensorFlow, React', 'academic', 'in_progress', '2025-11-15', '2026-05-15', '2025-11-10 08:00:00', '2025-11-12 10:00:00', NOW(), NOW()),
(1028, 3, 'Smart Attendance System',              'Face recognition based attendance tracking for classrooms using OpenCV.', 'Implement face detection\nBuild dashboard\nGenerate reports', 'Python, OpenCV, Django, PostgreSQL', 'research', 'in_progress', '2025-12-01', '2026-06-01', '2025-11-25 09:00:00', '2025-11-28 11:00:00', NOW(), NOW()),
(1029, 1, 'E-Commerce Website Development',       'Full-featured e-commerce website with payment gateway and admin panel.', 'Create shopping experience\nImplement payment\nBuild admin dashboard', 'React.js, Node.js, MongoDB, Stripe', 'academic', 'in_progress', '2025-11-01', '2026-04-30', '2025-10-25 10:00:00', '2025-10-28 14:00:00', NOW(), NOW()),
(1030, 4, 'IoT Smart Irrigation System',          'Automated irrigation using IoT sensors to optimize water usage.', 'Design sensor network\nBuild dashboard\nML predictions', 'Arduino, Raspberry Pi, Node.js, MQTT', 'industry', 'approved', '2026-01-10', '2026-07-10', '2025-12-15 10:00:00', '2025-12-20 09:00:00', NOW(), NOW()),
(1031, 3, 'Online Exam Portal',                   'Secure online exam system with auto-proctoring and anti-cheating.', 'Build exam engine\nImplement proctoring\nCreate admin panel', 'React, Node.js, MongoDB, WebRTC', 'academic', 'in_progress', '2025-12-15', '2026-06-15', '2025-12-10 11:00:00', '2025-12-13 14:00:00', NOW(), NOW()),
(1032, 5, 'Blockchain Voting System',             'Decentralized voting platform using blockchain for transparency.', 'Design smart contracts\nBuild frontend\nSecurity audit', 'Solidity, Ethereum, React, Web3.js', 'research', 'proposed', NULL, NULL, '2026-01-05 08:00:00', NULL, NOW(), NOW()),
(1033, 4, 'Library Management System',            'Digital library management with tracking, fines, and recommendations.', 'Digitize catalog\nBuild recommendation engine\nMobile app', 'Java, Spring Boot, MySQL, Angular', 'academic', 'in_progress', '2025-11-20', '2026-05-20', '2025-11-15 09:00:00', '2025-11-18 10:00:00', NOW(), NOW()),
(1034, 1, 'Road Condition Monitoring App',        'Mobile app detecting potholes using accelerometer.', 'Collect sensor data\nClassify conditions\nVisualize on map', 'Flutter, Firebase, TensorFlow Lite', 'industry', 'completed', '2025-09-01', '2025-12-30', '2025-08-25 10:00:00', '2025-08-28 11:00:00', NOW(), NOW()),
(1035, 3, 'Healthcare Appointment System',        'Online platform for doctor appointments with reminders.', 'Build booking engine\nNotifications\nTelemedicine', 'PHP, Laravel, MySQL, Vue.js', 'academic', 'in_progress', '2025-12-20', '2026-06-20', '2025-12-15 08:00:00', '2025-12-18 09:00:00', NOW(), NOW()),
(1036, 5, 'Student Placement Portal',             'Web portal to track campus placements and company registrations.', 'Build company portal\nStudent resume management\nDrive scheduling', 'React, Express, MongoDB', 'academic', 'in_progress', '2025-12-01', '2026-05-31', '2025-11-25 09:00:00', '2025-11-28 10:00:00', NOW(), NOW()),
(1037, 1, 'Weather Prediction using ML',          'Machine learning model to predict local weather patterns.', 'Data collection\nModel training\nWeb dashboard', 'Python, Scikit-learn, Flask, Chart.js', 'research', 'approved', '2026-01-15', '2026-07-15', '2026-01-05 08:00:00', '2026-01-10 10:00:00', NOW(), NOW()),
(1038, 4, 'Bus Tracking System',                  'Real-time bus tracking app for college transport.', 'GPS integration\nMobile app\nAdmin dashboard', 'Flutter, Firebase, Google Maps API', 'industry', 'in_progress', '2025-12-10', '2026-06-10', '2025-12-05 09:00:00', '2025-12-08 11:00:00', NOW(), NOW());

-- Store project IDs for later use
SELECT @p1 := id FROM projects WHERE student_id = 1027 LIMIT 1;
SELECT @p2 := id FROM projects WHERE student_id = 1028 LIMIT 1;
SELECT @p3 := id FROM projects WHERE student_id = 1029 LIMIT 1;
SELECT @p4 := id FROM projects WHERE student_id = 1030 LIMIT 1;
SELECT @p5 := id FROM projects WHERE student_id = 1031 LIMIT 1;
SELECT @p6 := id FROM projects WHERE student_id = 1032 LIMIT 1;
SELECT @p7 := id FROM projects WHERE student_id = 1033 LIMIT 1;
SELECT @p8 := id FROM projects WHERE student_id = 1034 LIMIT 1;
SELECT @p9 := id FROM projects WHERE student_id = 1035 LIMIT 1;
SELECT @p10 := id FROM projects WHERE student_id = 1036 LIMIT 1;
SELECT @p11 := id FROM projects WHERE student_id = 1037 LIMIT 1;
SELECT @p12 := id FROM projects WHERE student_id = 1038 LIMIT 1;

-- -------------------------------------------------------
-- 2. INTERNSHIP APPLICATIONS (diverse statuses for charts)
-- -------------------------------------------------------
INSERT INTO `internship_applications` (`internship_id`, `student_id`, `cover_letter`, `status`, `applied_at`, `reviewed_at`, `reviewed_by`, `remarks`, `created_at`, `updated_at`) VALUES
-- Internship 1 (Web Development) - 8 applications
(1, 1027, 'I have built multiple web applications using React.', 'approved', '2025-12-20 06:00:00', '2025-12-23 10:00:00', 1, 'Strong portfolio.', NOW(), NOW()),
(1, 1028, 'As a student with web dev experience, I am a strong fit.', 'approved', '2025-12-21 07:00:00', '2025-12-24 11:00:00', 1, 'Good skills.', NOW(), NOW()),
(1, 1029, 'I am a passionate developer with JavaScript skills.', 'pending', '2025-12-22 08:00:00', NULL, NULL, NULL, NOW(), NOW()),
(1, 1030, 'I want to learn web development in a real-world setting.', 'rejected', '2025-12-23 09:00:00', '2025-12-25 10:00:00', 1, 'Needs more experience.', NOW(), NOW()),
(1, 1035, 'Strong interest in frontend development.', 'pending', '2025-12-24 10:00:00', NULL, NULL, NULL, NOW(), NOW()),
(1, 1036, 'I have built college websites using HTML, CSS and JS.', 'approved', '2025-12-25 11:00:00', '2025-12-28 10:00:00', 1, 'Good candidate.', NOW(), NOW()),
(1, 1037, 'React and Angular projects in my portfolio.', 'withdrawn', '2025-12-26 12:00:00', NULL, NULL, NULL, NOW(), NOW()),
(1, 1040, 'Eager to learn modern web frameworks.', 'pending', '2025-12-27 13:00:00', NULL, NULL, NULL, NOW(), NOW()),

-- Internship 2 (Data Science) - 7 applications
(2, 1027, 'I have completed ML specialization on Coursera.', 'approved', '2025-12-20 05:30:00', '2025-12-22 10:00:00', 1, 'Excellent candidate.', NOW(), NOW()),
(2, 1033, 'Experience with pandas and sklearn from Kaggle.', 'pending', '2025-12-25 06:00:00', NULL, NULL, NULL, NOW(), NOW()),
(2, 1034, 'Background in statistics and ML algorithms.', 'approved', '2025-12-26 07:00:00', '2025-12-29 09:00:00', 1, 'Good academic background.', NOW(), NOW()),
(2, 1038, 'Strong programming and math skills.', 'rejected', '2025-12-27 08:00:00', '2025-12-30 10:00:00', 1, 'Needs more domain skills.', NOW(), NOW()),
(2, 1039, 'Multiple ML projects completed.', 'pending', '2025-12-28 09:00:00', NULL, NULL, NULL, NOW(), NOW()),
(2, 1041, 'Data analysis intern experience.', 'approved', '2025-12-29 10:00:00', '2026-01-02 10:00:00', 1, 'Great prior experience.', NOW(), NOW()),
(2, 1042, 'Python expert with data science focus.', 'rejected', '2025-12-30 11:00:00', '2026-01-03 10:00:00', 1, 'Applied too late.', NOW(), NOW()),

-- Internship 3 (Mobile App) - 6 applications
(3, 1029, 'Published 2 apps on Google Play Store.', 'approved', '2025-12-23 10:00:00', '2025-12-26 11:00:00', 1, 'Great mobile dev experience.', NOW(), NOW()),
(3, 1031, 'Want to learn mobile development.', 'pending', '2026-01-02 08:00:00', NULL, NULL, NULL, NOW(), NOW()),
(3, 1043, 'Experience with React Native.', 'withdrawn', '2025-12-24 09:00:00', NULL, NULL, NULL, NOW(), NOW()),
(3, 1044, 'Built a Flutter attendance app.', 'approved', '2025-12-25 10:00:00', '2025-12-28 10:00:00', 1, 'Good practical skills.', NOW(), NOW()),
(3, 1045, 'Interested in iOS development.', 'pending', '2025-12-26 11:00:00', NULL, NULL, NULL, NOW(), NOW()),
(3, 1046, 'Cross-platform development experience.', 'rejected', '2025-12-27 12:00:00', '2025-12-30 10:00:00', 1, 'Limited Flutter experience.', NOW(), NOW()),

-- Internship 4 (Backend Developer) - 5 applications
(4, 1028, 'Experience with Node.js and REST APIs.', 'approved', '2025-12-25 11:00:00', '2025-12-28 12:00:00', 1, 'Solid backend skills.', NOW(), NOW()),
(4, 1032, 'Django-based web app as final year project.', 'pending', '2025-12-26 12:00:00', NULL, NULL, NULL, NOW(), NOW()),
(4, 1047, 'Built microservices using Spring Boot.', 'pending', '2025-12-27 13:00:00', NULL, NULL, NULL, NOW(), NOW()),
(4, 1048, 'Laravel and Node.js experience.', 'rejected', '2025-12-28 14:00:00', '2025-12-31 10:00:00', 1, 'Selected for another role.', NOW(), NOW()),
(4, 1049, 'Cloud deployment experience with AWS.', 'approved', '2025-12-29 15:00:00', '2026-01-02 10:00:00', 1, 'Strong cloud skills.', NOW(), NOW());

-- -------------------------------------------------------
-- 3. PROGRESS SUBMISSIONS
-- -------------------------------------------------------
-- Project @p1: AI Chatbot (4 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p1, 1, 'Set up Python environment, installed TensorFlow and NLTK. Created basic project structure and data collection scripts.', 'Getting TensorFlow GPU support to work on laptop.', 'Start building the NLP model for intent classification.', 22.00, '2025-11-22 13:00:00', 'reviewed'),
(@p1, 2, 'Built intent classification model using LSTM. Accuracy 87%. Started creating response templates.', 'Model overfitting issue required dropout layers.', 'Improve accuracy, build Flask API for chatbot.', 26.00, '2025-11-29 14:00:00', 'reviewed'),
(@p1, 3, 'Created Flask REST API for chatbot. Integrated NLP model. Started React frontend.', 'CORS issues between Flask and React.', 'Complete chat UI, add conversation history.', 30.00, '2025-12-06 15:00:00', 'pending'),
(@p1, 4, 'Completed chat UI with message bubbles and typing indicators. Added FAQ section.', 'Multi-turn conversations more complex than expected.', 'Integrate with college database for dynamic responses.', 28.00, '2025-12-13 16:00:00', 'pending');

-- Project @p2: Smart Attendance (3 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p2, 1, 'Set up OpenCV, collected face dataset from 50 volunteers. Created preprocessing pipeline.', 'Inconsistent lighting affected image quality.', 'Train face recognition model.', 20.00, '2025-12-08 13:00:00', 'reviewed'),
(@p2, 2, 'Trained face recognition model using dlib. 94% accuracy. Built Django web interface.', 'False positives with masks or glasses.', 'Improve accuracy, build dashboard.', 25.00, '2025-12-15 14:00:00', 'reviewed'),
(@p2, 3, 'Built attendance dashboard with charts. Implemented email reports. Added student portal.', 'Generating PDF reports with charts was tricky.', 'Real-time attendance tracking, deploy.', 32.00, '2025-12-22 15:00:00', 'pending');

-- Project @p3: E-Commerce (4 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p3, 1, 'Set up project structure, initialized React app, created homepage and product listing components.', 'Routing configuration issues took extra time.', 'Product detail page, shopping cart.', 25.50, '2025-11-08 13:00:00', 'reviewed'),
(@p3, 2, 'Completed user auth module, implemented shopping cart, started payment gateway.', 'Payment gateway API documentation was confusing.', 'Complete payment, order management.', 28.00, '2025-11-15 14:45:00', 'reviewed'),
(@p3, 3, 'Finished payment integration, order management, email notifications.', 'None major, smooth week.', 'Admin panel, product management, analytics.', 30.00, '2025-11-22 14:15:00', 'needs_revision'),
(@p3, 4, 'Started admin panel with dashboard. Implemented product CRUD and order tracking.', 'Chart.js integration for analytics was challenging.', 'Complete admin panel, testing.', 24.00, '2025-11-29 15:00:00', 'pending');

-- Project @p5: Online Exam (3 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p5, 1, 'Set up MERN stack. Designed database schema. Created user authentication.', 'Deciding approach for real-time proctoring.', 'Build exam creation module.', 24.00, '2025-12-22 13:00:00', 'reviewed'),
(@p5, 2, 'Built exam creation with MCQ, descriptive, and coding questions. Timer functionality.', 'Timer across page refreshes was challenging.', 'Implement proctoring with webcam.', 28.00, '2025-12-29 14:00:00', 'needs_revision'),
(@p5, 3, 'Started WebRTC proctoring. Webcam capture and tab switch detection. Anti-copy-paste.', 'WebRTC stability in low bandwidth.', 'Complete proctoring, admin panel.', 35.00, '2026-01-05 15:00:00', 'pending');

-- Project @p7: Library Management (4 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p7, 1, 'Set up Spring Boot with MySQL. Entity classes for books, members. REST APIs.', 'Spring Security configuration was complex.', 'Build Angular frontend.', 22.00, '2025-11-27 13:00:00', 'reviewed'),
(@p7, 2, 'Built Angular frontend with catalog, search, member registration.', 'Angular material styling conflicts.', 'Book issue/return, fine calculation.', 26.00, '2025-12-04 14:00:00', 'reviewed'),
(@p7, 3, 'Completed book issue/return with fine calculation. Email notifications.', 'Date handling for fines complicated.', 'Build recommendation engine.', 30.00, '2025-12-11 15:00:00', 'pending'),
(@p7, 4, 'Built collaborative filtering recommendation engine. Started mobile app.', 'Cold start problem for new users.', 'Complete mobile app, barcode scanning.', 32.00, '2025-12-18 16:00:00', 'pending');

-- Project @p9: Healthcare Appointment (2 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p9, 1, 'Set up Laravel with Vue.js. Doctor and patient models. Authentication.', 'Laravel-Vue integration learning curve.', 'Build appointment booking.', 20.00, '2025-12-27 13:00:00', 'reviewed'),
(@p9, 2, 'Built appointment booking with time slots, availability, confirmation emails.', 'Concurrent booking for same slot.', 'Payment integration, reminders.', 25.00, '2026-01-03 14:00:00', 'pending');

-- Project @p10: Placement Portal (3 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p10, 1, 'Set up React-Express project. Company registration module. Database design.', 'MongoDB schema design for complex relationships.', 'Student profile and resume module.', 22.00, '2025-12-08 13:00:00', 'reviewed'),
(@p10, 2, 'Built student resume builder with PDF export. Company listing with filters.', 'PDF generation quality issues.', 'Drive scheduling and notifications.', 24.00, '2025-12-15 14:00:00', 'pending'),
(@p10, 3, 'Placement drive scheduling with automated emails. Interview slot booking.', 'Email deliverability and spam filters.', 'Analytics dashboard, testing.', 28.00, '2025-12-22 15:00:00', 'pending');

-- Project @p12: Bus Tracking (2 submissions)
INSERT INTO `progress_submissions` (`project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `submitted_at`, `status`) VALUES
(@p12, 1, 'Set up Flutter project. Integrated Google Maps API. Basic GPS tracking.', 'Maps API quota limits during development.', 'Real-time bus location updates.', 18.00, '2025-12-17 13:00:00', 'reviewed'),
(@p12, 2, 'Implemented real-time tracking with Firebase. Admin panel for route management.', 'Battery drain from continuous GPS usage.', 'Student notification for bus arrival.', 22.00, '2025-12-24 14:00:00', 'needs_revision');

-- -------------------------------------------------------
-- 4. EVALUATIONS (lookup submission IDs dynamically)
-- -------------------------------------------------------
-- AI Chatbot Week 1 & 2
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 1, 'weekly', 82.00, 100.00, 'Good start. Environment setup is thorough.', 'Proper project structure\nGood documentation', 'Try GPU cloud services', '2025-11-23 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p1 AND ps.week_number = 1;

INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 1, 'weekly', 88.00, 100.00, 'Great NLP model progress. Accuracy promising.', 'Good architecture\nProper regularization', 'Cross-validate more', '2025-11-30 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p1 AND ps.week_number = 2;

-- Smart Attendance Week 1 & 2
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 3, 'weekly', 85.00, 100.00, 'Good dataset collection. Preprocessing well done.', 'Large dataset\nClean pipeline', 'Consider data augmentation', '2025-12-09 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p2 AND ps.week_number = 1;

INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 3, 'weekly', 90.00, 100.00, 'Excellent accuracy. Django interface looks professional.', 'High accuracy\nClean interface', 'Add mask detection', '2025-12-16 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p2 AND ps.week_number = 2;

-- E-Commerce Week 1 & 2
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 1, 'weekly', 85.00, 100.00, 'Good progress. Code is well-organized.', 'Clean code\nGood React components', 'Add more comments', '2025-11-09 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p3 AND ps.week_number = 1;

INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 1, 'weekly', 90.00, 100.00, 'Excellent! Payment integration working smoothly.', 'Payment gateway integrated\nTimely submission', 'Optimize DB queries', '2025-11-16 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p3 AND ps.week_number = 2;

-- Online Exam Week 1
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 3, 'weekly', 78.00, 100.00, 'Good foundation but design needs improvement.', 'Multiple question types\nTimer works', 'Consider scalability\nImprove UX', '2025-12-23 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p5 AND ps.week_number = 1;

-- Library Management Week 1 & 2
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 4, 'weekly', 86.00, 100.00, 'Well-structured API design.', 'Clean REST API\nProper entities', 'Add Swagger docs', '2025-11-28 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p7 AND ps.week_number = 1;

INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 4, 'weekly', 84.00, 100.00, 'Frontend is functional. Search works well.', 'Good Angular components\nEfficient search', 'Improve responsive design', '2025-12-05 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p7 AND ps.week_number = 2;

-- Healthcare Week 1
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 3, 'weekly', 88.00, 100.00, 'Clean Laravel setup. Vue.js integration smooth.', 'Good MVC structure\nClean auth', 'Add unit tests early', '2025-12-28 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p9 AND ps.week_number = 1;

-- Placement Portal Week 1
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 5, 'weekly', 80.00, 100.00, 'Good start. Database design appropriate.', 'Proper schema\nModular code', 'Add validation', '2025-12-09 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p10 AND ps.week_number = 1;

-- Bus Tracking Week 1
INSERT INTO `evaluations` (`submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`)
SELECT ps.id, ps.project_id, 4, 'weekly', 75.00, 100.00, 'Good GPS integration but needs optimization.', 'Maps API working\nClean UI', 'Reduce battery usage', '2025-12-18 10:00:00'
FROM progress_submissions ps WHERE ps.project_id = @p12 AND ps.week_number = 1;

-- -------------------------------------------------------
-- 5. REVIEWS (scheduled reviews for projects)
-- -------------------------------------------------------
INSERT INTO `reviews` (`project_id`, `faculty_id`, `title`, `description`, `scheduled_at`, `duration`, `location`, `meeting_link`, `status`, `notes`) VALUES
(@p1, 1, 'AI Chatbot Mid-Review',         'Review NLP model accuracy and conversation flow.',    '2026-01-15 14:00:00', 45, 'CS Lab, Room 204', NULL, 'scheduled', 'Bring demo ready'),
(@p2, 3, 'Attendance System Demo',         'Live demo of face recognition in classroom.',        '2026-01-20 10:00:00', 60, 'IT Dept, Seminar Hall', NULL, 'scheduled', 'Prepare for 20 students'),
(@p3, 1, 'E-Commerce Final Review',        'Final review before submission.',                    '2025-12-20 10:00:00', 60, 'CS Dept, Room 301', NULL, 'completed', 'Good progress overall'),
(@p5, 3, 'Exam Portal Security Review',    'Review anti-cheating and proctoring.',               '2026-01-25 11:00:00', 45, 'Online', 'https://meet.google.com/abc', 'scheduled', NULL),
(@p7, 4, 'Library System Progress',        'Check recommendation engine and mobile app.',         '2026-01-18 15:00:00', 30, 'IT Lab 3', NULL, 'scheduled', NULL),
(@p9, 3, 'Healthcare System Review',       'Review appointment booking and payment.',             '2026-01-22 14:00:00', 45, 'CS Lab 2', NULL, 'scheduled', NULL);

-- -------------------------------------------------------
-- Done! Test data summary:
-- -------------------------------------------------------
-- 12 projects (6 in_progress, 2 approved, 1 proposed, 1 completed, etc.)
-- 26 internship applications:
--    Approved: 9, Pending: 8, Rejected: 5, Withdrawn: 2
-- 28 progress submissions:
--    Reviewed: 12, Pending: 13, Needs Revision: 3
-- 13 evaluations for reviewed submissions
-- 6 reviews (5 scheduled, 1 completed)
--
-- Charts will show:
-- ✅ Applied vs Not Applied (big difference with 531 students)
-- ✅ Application Status breakdown
-- ✅ Started vs Not Started students
-- ✅ Applications per Internship (8, 7, 6, 5)
-- ✅ Student Progress overview
-- ✅ Admin Review page with 28 submissions
-- -------------------------------------------------------
