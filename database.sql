-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 09, 2026 at 02:06 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `internship_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login', 'Admin logged in successfully', '127.0.0.1', NULL, '2025-12-25 03:30:00'),
(2, 3, 'login', 'User logged in successfully', '127.0.0.1', NULL, '2025-12-25 05:00:00'),
(3, 3, 'apply_internship', 'Applied for internship: Web Development Intern', '127.0.0.1', NULL, '2025-12-20 05:00:00'),
(4, 3, 'submit_progress', 'Submitted week 3 progress report', '127.0.0.1', NULL, '2025-11-22 14:15:00'),
(5, 2, 'login', 'User logged in successfully', '127.0.0.1', NULL, '2025-12-25 03:15:00'),
(6, 2, 'evaluate_submission', 'Evaluated week 2 progress for project #1', '127.0.0.1', NULL, '2025-11-16 06:00:00'),
(7, 1, 'login', 'User logged in successfully', '::1', NULL, '2025-12-28 10:13:03'),
(8, 1, 'logout', 'User logged out', '::1', NULL, '2025-12-28 12:45:09'),
(9, 2, 'login', 'User logged in successfully', '::1', NULL, '2025-12-28 12:45:48'),
(10, 2, 'logout', 'User logged out', '::1', NULL, '2025-12-28 12:46:27'),
(11, 3, 'login', 'User logged in successfully', '::1', NULL, '2025-12-28 12:46:39'),
(12, 3, 'logout', 'User logged out', '::1', NULL, '2025-12-28 12:47:37'),
(13, 1, 'login', 'User logged in successfully', '::1', NULL, '2025-12-30 16:50:36'),
(14, 1, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 04:55:05'),
(15, 1, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:01:20'),
(16, 2, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:01:40'),
(17, 2, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:06:01'),
(18, 3, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:06:21'),
(19, 3, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:07:45'),
(20, 3, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:08:59'),
(21, 3, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:39:08'),
(22, 1, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:42:22'),
(23, 1, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:43:41'),
(24, 3, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:43:52'),
(25, 3, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:46:00'),
(26, 2, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 05:46:12'),
(27, 2, 'logout', 'User logged out', '::1', NULL, '2025-12-31 05:48:02'),
(28, 1, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 06:56:24'),
(29, 1, 'logout', 'User logged out', '::1', NULL, '2025-12-31 07:00:36'),
(30, 2, 'login', 'User logged in successfully', '::1', NULL, '2025-12-31 07:00:53'),
(31, 2, 'logout', 'User logged out', '::1', NULL, '2026-01-02 05:16:24'),
(32, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 05:17:21'),
(33, 1, 'logout', 'User logged out', '::1', NULL, '2026-01-02 10:47:10'),
(34, 2, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 10:47:23'),
(35, 2, 'logout', 'User logged out', '::1', NULL, '2026-01-02 10:57:51'),
(36, 3, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 10:58:04'),
(37, 3, 'logout', 'User logged out', '::1', NULL, '2026-01-02 10:59:12'),
(38, 2, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 10:59:22'),
(39, 2, 'updated', 'Updated review #3 status to completed', NULL, NULL, '2026-01-02 11:03:23'),
(40, 2, 'updated', 'Updated review #3 status to completed', NULL, NULL, '2026-01-02 11:03:26'),
(41, 2, 'updated', 'Updated review #3 status to completed', NULL, NULL, '2026-01-02 11:04:00'),
(42, 2, 'updated', 'Updated review #3 status to completed', NULL, NULL, '2026-01-02 11:06:09'),
(43, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 11:18:09'),
(44, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 12:04:57'),
(45, 2, 'logout', 'User logged out', '::1', NULL, '2026-01-02 12:29:46'),
(46, 3, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 12:30:04'),
(47, 3, 'logout', 'User logged out', '::1', NULL, '2026-01-02 12:31:35'),
(48, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 12:31:51'),
(49, 1, 'logout', 'User logged out', '::1', NULL, '2026-01-02 12:32:53'),
(50, 3, 'login', 'User logged in successfully', '::1', NULL, '2026-01-02 12:33:36'),
(51, 3, 'logout', 'User logged out', '::1', NULL, '2026-01-03 05:21:37'),
(52, 3, 'login', 'User logged in successfully', '::1', NULL, '2026-01-03 05:21:53'),
(53, 3, 'logout', 'User logged out', '::1', NULL, '2026-01-03 05:41:20'),
(54, 2, 'login', 'User logged in successfully', '::1', NULL, '2026-01-03 05:41:30'),
(55, 2, 'logout', 'User logged out', '::1', NULL, '2026-01-03 05:48:43'),
(56, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-03 05:53:35'),
(57, 1, 'logout', 'User logged out', '::1', NULL, '2026-01-03 05:56:05'),
(58, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-03 06:06:08'),
(59, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-03 06:07:05'),
(60, 1, 'logout', 'User logged out', '::1', NULL, '2026-01-03 06:11:04'),
(61, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-01-06 10:32:53'),
(62, 1, 'logout', 'User logged out', '::1', NULL, '2026-01-06 10:33:19'),
(63, 2, 'login', 'User logged in successfully', '::1', NULL, '2026-01-06 10:33:48'),
(64, 2, 'logout', 'User logged out', '::1', NULL, '2026-01-06 10:34:19'),
(65, 3, 'login', 'User logged in successfully', '::1', NULL, '2026-01-06 10:34:34'),
(66, 3, 'logout', 'User logged out', '::1', NULL, '2026-01-06 10:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `target_audience` enum('all','students','faculty') DEFAULT 'all',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `is_active` tinyint(1) DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `created_by`, `target_audience`, `priority`, `is_active`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'System Maintenance Notice', 'The portal will undergo scheduled maintenance on Dec 31, 2025 from 2:00 AM to 4:00 AM. Please save your work.', 1, 'all', 'high', 1, '2025-12-31 18:29:59', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(2, 'New Internship Opportunities', 'Several new internship opportunities have been posted. Students are encouraged to apply before the deadlines.', 1, 'students', 'medium', 1, '2026-01-31 18:29:59', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(3, 'Project Submission Deadline', 'Reminder: Final project submissions are due by April 30, 2026. Please ensure all documentation is complete.', 1, 'students', 'high', 1, '2026-04-25 18:29:59', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(4, 'twsr', 'test', 1, 'all', 'high', 1, '2026-01-04 18:30:00', '2026-01-02 05:30:27', '2026-01-02 05:30:27');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL COMMENT 'Size in KB',
  `document_type` enum('proposal','report','certificate','resume','other') NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `project_id`, `title`, `file_path`, `file_type`, `file_size`, `document_type`, `uploaded_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'test', '../uploads/documents/695126de7a500_1766926046.pdf', 'pdf', 1323, 'report', '2025-12-28 12:47:26', '2025-12-28 12:47:26', '2025-12-28 12:47:26'),
(2, 3, 1, 'test2', '../uploads/documents/6954b881520f7_1767159937.pdf', 'pdf', 90, 'other', '2025-12-31 05:45:37', '2025-12-31 05:45:37', '2025-12-31 05:45:37');

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `submission_id` bigint(20) UNSIGNED DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `evaluation_type` enum('weekly','mid_term','final') NOT NULL,
  `marks` decimal(5,2) DEFAULT NULL,
  `max_marks` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `improvements` text DEFAULT NULL,
  `evaluated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluations`
--

INSERT INTO `evaluations` (`id`, `submission_id`, `project_id`, `faculty_id`, `evaluation_type`, `marks`, `max_marks`, `feedback`, `strengths`, `improvements`, `evaluated_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'weekly', 85.00, 100.00, 'Good progress on the project. The code structure is well-organized and follows best practices.', 'Clean code structure\nGood use of React components\nProper Git commits', 'Add more comments\nImprove error handling\nConsider adding unit tests', '2025-11-09 04:30:00', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(2, 2, 1, 1, 'weekly', 90.00, 100.00, 'Excellent work this week! Payment integration is working smoothly.', 'Successfully integrated payment gateway\nGood documentation\nTimely submission', 'Could optimize some database queries\nAdd loading states for better UX', '2025-11-16 06:00:00', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(5, NULL, 1, 1, 'weekly', 80.00, 100.00, 'Good', NULL, NULL, '2025-12-31 07:01:20', '2025-12-31 07:01:20', '2025-12-31 07:01:20');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `user_id`, `employee_id`, `department`, `designation`, `qualification`, `specialization`, `experience_years`, `created_at`, `updated_at`) VALUES
(1, 2, 'FAC001', 'Computer Science', 'Associate Professor', 'PhD in Computer Science', 'Machine Learning, Data Science', 10, '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(2, 4, 'FAC002', 'Information Technology', 'Assistant Professor', 'PhD in Information Technology', 'Web Development, Cloud Computing', 7, '2025-12-28 10:12:31', '2025-12-28 10:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `internships`
--

CREATE TABLE `internships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `stipend` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `posted_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','closed','draft') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internships`
--

INSERT INTO `internships` (`id`, `title`, `company_name`, `description`, `requirements`, `location`, `duration`, `stipend`, `start_date`, `end_date`, `application_deadline`, `posted_by`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Web Development Intern', 'Tech Corp Ltd', 'Looking for passionate web developers to join our team for a 6-month internship program. Work on real-world projects using modern web technologies.', 'Strong knowledge of HTML, CSS, JavaScript\nExperience with React or Angular\nGood problem-solving skills', 'Remote', '6 months', '₹15,000/month', '2026-02-01', '2026-07-31', '2026-01-31', 1, 'active', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(2, 'Data Science Intern', 'Analytics Pro', 'Join our data science team to work on exciting ML projects and gain hands-on experience with big data.', 'Python programming\nKnowledge of ML libraries (sklearn, pandas)\nStatistics background', 'Bangalore, India', '4 months', '₹20,000/month', '2026-03-01', '2026-06-30', '2026-02-15', 1, 'active', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(3, 'Mobile App Developer', 'AppWorks Solutions', 'Develop innovative mobile applications for iOS and Android platforms.', 'Flutter or React Native experience\nUI/UX design understanding\nAPI integration skills', 'Hyderabad, India', '6 months', '₹18,000/month', '2026-02-15', '2026-08-15', '2026-02-01', 1, 'active', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(4, 'Backend Developer Intern', 'CloudTech Systems', 'Work with our backend team to build scalable APIs and microservices.', 'Node.js or Python\nDatabase knowledge (SQL/NoSQL)\nRESTful API design', 'Mumbai, India', '5 months', '₹22,000/month', '2026-03-01', '2026-07-31', '2026-02-20', 1, 'active', '2025-12-28 10:12:31', '2025-12-28 10:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `internship_applications`
--

CREATE TABLE `internship_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `internship_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','withdrawn') DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internship_applications`
--

INSERT INTO `internship_applications` (`id`, `internship_id`, `student_id`, `cover_letter`, `resume_path`, `status`, `applied_at`, `reviewed_at`, `reviewed_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'I am very interested in this web development internship. I have strong skills in React and have completed several projects.', NULL, 'pending', '2025-12-20 05:00:00', NULL, NULL, NULL, '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(3, 3, 1, 'I would love to work on mobile app development. I have experience with Flutter and have built 2 apps.', NULL, 'pending', '2025-12-22 03:45:00', NULL, NULL, NULL, '2025-12-28 10:12:31', '2025-12-28 10:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `related_type` varchar(50) DEFAULT NULL COMMENT 'project, internship, submission, review',
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `related_type`, `related_id`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'Application Received', 'Your application for Web Development Intern has been received and is under review.', 'info', 'internship', 1, 1, NULL, '2025-12-20 05:01:00', '2025-12-28 10:12:31'),
(2, 3, 'Project Approved', 'Your project \"E-Commerce Website Development\" has been approved by Dr. John Smith.', 'success', 'project', 1, 1, NULL, '2025-11-02 03:45:00', '2025-12-28 10:12:31'),
(3, 3, 'Evaluation Completed', 'Your week 1 progress has been evaluated. Score: 85/100', 'success', 'evaluation', 1, 1, '2026-01-03 05:32:09', '2025-11-09 04:35:00', '2026-01-03 05:32:09'),
(4, 3, 'Review Scheduled', 'Mid-Term Project Review scheduled for Dec 28, 2025 at 10:00 AM', 'info', 'review', 1, 1, '2026-01-03 05:32:09', '2025-12-24 10:30:00', '2026-01-03 05:32:09'),
(6, 3, 'New Internship Posted', 'New internship opportunity: Backend Developer Intern at CloudTech Systems', 'info', 'internship', 4, 1, '2026-01-03 05:32:09', '2025-12-23 09:00:00', '2026-01-03 05:32:09'),
(7, 3, 'Submission Rejected', 'Your Week submission has been rejected. Reason: Checkomce (Week 4)', 'warning', NULL, 6, 1, '2026-01-03 05:32:09', '2026-01-02 10:59:48', '2026-01-03 05:32:09'),
(8, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, '2026-01-03 05:32:09', '2026-01-02 11:00:05', '2026-01-03 05:32:09'),
(9, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, NULL, '2026-01-02 11:00:09', '2026-01-02 12:30:25'),
(10, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, NULL, '2026-01-02 11:03:23', '2026-01-02 12:30:23'),
(11, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, NULL, '2026-01-02 11:03:26', '2026-01-02 12:30:21'),
(12, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, NULL, '2026-01-02 11:04:00', '2026-01-02 12:30:19'),
(13, 3, 'Review Completed', 'The review for \"E-Commerce Website Development\" has been completed', 'success', NULL, 3, 1, NULL, '2026-01-02 11:06:09', '2026-01-02 12:30:17');

-- --------------------------------------------------------

--
-- Table structure for table `progress_submissions`
--

CREATE TABLE `progress_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `week_number` int(11) NOT NULL,
  `work_done` text NOT NULL,
  `challenges_faced` text DEFAULT NULL,
  `next_week_plan` text DEFAULT NULL,
  `hours_worked` decimal(5,2) DEFAULT NULL,
  `attachments` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','reviewed','needs_revision') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `progress_submissions`
--

INSERT INTO `progress_submissions` (`id`, `project_id`, `week_number`, `work_done`, `challenges_faced`, `next_week_plan`, `hours_worked`, `attachments`, `submitted_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Set up project structure, initialized React app, created basic components for homepage and product listing.', 'Had some issues with routing configuration which took extra time.', 'Complete product detail page, implement shopping cart functionality, start working on user authentication.', 25.50, NULL, '2025-11-08 13:00:00', 'reviewed', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(2, 1, 2, 'Completed user authentication module, implemented shopping cart, started payment gateway integration.', 'Payment gateway API documentation was confusing initially.', 'Complete payment integration, add order management, implement email notifications.', 28.00, NULL, '2025-11-15 14:45:00', 'reviewed', '2025-12-28 10:12:31', '2025-12-28 10:12:31'),
(3, 1, 3, 'Finished payment gateway integration, added order management system, implemented email notifications.', 'None major, everything went smoothly this week.', 'Start admin panel development, implement product management, add analytics dashboard.', 30.00, NULL, '2025-11-22 14:15:00', 'needs_revision', '2025-12-28 10:12:31', '2025-12-31 05:47:13'),
(6, 1, 4, '60', 'no', 'noty yet planed', 24.00, 'uploads/documents/6957a4f5a17b0_1767351541.pdf', '2026-01-02 10:59:01', 'needs_revision', '2026-01-02 10:59:01', '2026-01-02 10:59:48');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `objectives` text DEFAULT NULL,
  `technology_stack` text DEFAULT NULL,
  `project_type` enum('internship','academic','research','industry') NOT NULL,
  `status` enum('proposed','approved','in_progress','completed','rejected') DEFAULT 'proposed',
  `start_date` date DEFAULT NULL,
  `expected_end_date` date DEFAULT NULL,
  `actual_end_date` date DEFAULT NULL,
  `proposal_document` varchar(255) DEFAULT NULL,
  `final_report` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `student_id`, `faculty_id`, `title`, `description`, `objectives`, `technology_stack`, `project_type`, `status`, `start_date`, `expected_end_date`, `actual_end_date`, `proposal_document`, `final_report`, `submitted_at`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'E-Commerce Website Development', 'Development of a full-featured e-commerce website with payment gateway integration and admin panel.', 'Create user-friendly shopping experience\nImplement secure payment system\nBuild comprehensive admin dashboard', 'React.js, Node.js, MongoDB, Express.js, Stripe API', 'academic', 'in_progress', '2025-11-01', '2026-04-30', NULL, NULL, NULL, NULL, NULL, '2025-12-28 10:12:31', '2025-12-28 10:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `scheduled_at` datetime NOT NULL,
  `duration` int(11) DEFAULT 30 COMMENT 'Duration in minutes',
  `location` varchar(255) DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled','rescheduled') DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `project_id`, `faculty_id`, `title`, `description`, `scheduled_at`, `duration`, `location`, `meeting_link`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Mid-Term Project Review', 'Discussion about project progress, challenges faced, and upcoming milestones.', '2025-12-28 10:00:00', 45, 'CS Department, Room 301', NULL, 'scheduled', NULL, '2025-12-28 10:12:31', '2025-12-28 10:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `cgpa` decimal(4,2) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `guardian_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `roll_number`, `department`, `year`, `semester`, `status`, `cgpa`, `date_of_birth`, `address`, `guardian_name`, `guardian_phone`, `created_at`, `updated_at`) VALUES
(1, 3, 'CS2021001', 'Computer Science', 4, 7, 'active', 8.50, '2003-05-15', NULL, NULL, NULL, '2025-12-28 10:12:31', '2026-01-02 05:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','faculty','student') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') DEFAULT 'active',
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `status`, `approval_status`, `approved_by`, `approved_at`, `rejection_reason`, `profile_photo`, `phone`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@portal.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 'approved', NULL, '2025-12-28 10:12:31', NULL, NULL, '9876543210', NULL, '2025-12-28 10:12:31', '2025-12-31 04:50:49'),
(2, 'Faculty ', 'faculty@portal.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'faculty', 'active', 'approved', NULL, '2025-12-28 10:12:31', NULL, NULL, '9876543211', NULL, '2025-12-28 10:12:31', '2025-12-31 04:50:49'),
(3, 'Student ', 'student@portal.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active', 'approved', NULL, '2025-12-28 10:12:31', NULL, NULL, '9876543212', NULL, '2025-12-28 10:12:31', '2025-12-31 04:50:49'),
(4, 'Test Faculty', 'sarah.johnson@portal.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'faculty', 'active', 'approved', NULL, '2025-12-28 10:12:31', NULL, NULL, '9876543213', NULL, '2025-12-28 10:12:31', '2026-01-02 12:32:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_audience` (`target_audience`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_type` (`document_type`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `submission_id` (`submission_id`),
  ADD KEY `faculty_id` (`faculty_id`),
  ADD KEY `idx_project` (`project_id`),
  ADD KEY `idx_type` (`evaluation_type`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_employee_id` (`employee_id`),
  ADD KEY `idx_department` (`department`);

--
-- Indexes for table `internships`
--
ALTER TABLE `internships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posted_by` (`posted_by`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_company` (`company_name`);

--
-- Indexes for table `internship_applications`
--
ALTER TABLE `internship_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `internship_id` (`internship_id`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_student` (`student_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_read` (`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `progress_submissions`
--
ALTER TABLE `progress_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project` (`project_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_student` (`student_id`),
  ADD KEY `idx_faculty` (`faculty_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `faculty_id` (`faculty_id`),
  ADD KEY `idx_scheduled` (`scheduled_at`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_roll_number` (`roll_number`),
  ADD KEY `idx_department` (`department`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `fk_approved_by` (`approved_by`),
  ADD KEY `idx_approval_status` (`approval_status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `internships`
--
ALTER TABLE `internships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `internship_applications`
--
ALTER TABLE `internship_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `progress_submissions`
--
ALTER TABLE `progress_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `progress_submissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_3` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty`
--
ALTER TABLE `faculty`
  ADD CONSTRAINT `faculty_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internships`
--
ALTER TABLE `internships`
  ADD CONSTRAINT `internships_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internship_applications`
--
ALTER TABLE `internship_applications`
  ADD CONSTRAINT `internship_applications_ibfk_1` FOREIGN KEY (`internship_id`) REFERENCES `internships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internship_applications_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internship_applications_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `progress_submissions`
--
ALTER TABLE `progress_submissions`
  ADD CONSTRAINT `progress_submissions_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
