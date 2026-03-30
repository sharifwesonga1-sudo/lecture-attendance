-- =============================================
-- Smart Lecture Attendance Management System
-- Database Schema
-- =============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `attendance_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `attendance_db`;

-- =============================================
-- ROLES TABLE
-- =============================================
CREATE TABLE `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(191) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role_id` INT NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active','inactive','locked') DEFAULT 'active',
    `login_attempts` INT DEFAULT 0,
    `last_login` DATETIME DEFAULT NULL,
    `locked_until` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT,
    INDEX `idx_users_email` (`email`),
    INDEX `idx_users_role` (`role_id`),
    INDEX `idx_users_status` (`status`)
) ENGINE=InnoDB;

-- =============================================
-- PASSWORD RESETS TABLE
-- =============================================
CREATE TABLE `password_resets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `used` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_password_reset_token` (`token`)
) ENGINE=InnoDB;

-- =============================================
-- DEPARTMENTS TABLE
-- =============================================
CREATE TABLE `departments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL UNIQUE,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `head_of_dept` VARCHAR(150) DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_dept_code` (`code`)
) ENGINE=InnoDB;

-- =============================================
-- COURSES TABLE
-- =============================================
CREATE TABLE `courses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(200) NOT NULL,
    `credit_units` INT DEFAULT 3,
    `department_id` INT NOT NULL,
    `semester` ENUM('1','2') DEFAULT '1',
    `year_of_study` INT DEFAULT 1,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE RESTRICT,
    INDEX `idx_course_code` (`code`),
    INDEX `idx_course_dept` (`department_id`)
) ENGINE=InnoDB;

-- =============================================
-- STUDENTS TABLE
-- =============================================
CREATE TABLE `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `student_id` VARCHAR(50) NOT NULL UNIQUE,
    `department_id` INT NOT NULL,
    `year_of_study` INT DEFAULT 1,
    `pin_code` VARCHAR(10) DEFAULT NULL,
    `qr_code` VARCHAR(255) DEFAULT NULL,
    `date_of_birth` DATE DEFAULT NULL,
    `gender` ENUM('Male','Female','Other') DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `guardian_name` VARCHAR(150) DEFAULT NULL,
    `guardian_phone` VARCHAR(20) DEFAULT NULL,
    `enrollment_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE RESTRICT,
    INDEX `idx_student_sid` (`student_id`),
    INDEX `idx_student_dept` (`department_id`),
    INDEX `idx_student_pin` (`pin_code`)
) ENGINE=InnoDB;

-- =============================================
-- LECTURERS TABLE
-- =============================================
CREATE TABLE `lecturers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `staff_id` VARCHAR(50) NOT NULL UNIQUE,
    `department_id` INT NOT NULL,
    `title` VARCHAR(30) DEFAULT 'Mr.',
    `specialization` VARCHAR(200) DEFAULT NULL,
    `qualification` VARCHAR(200) DEFAULT NULL,
    `date_joined` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE RESTRICT,
    INDEX `idx_lecturer_sid` (`staff_id`),
    INDEX `idx_lecturer_dept` (`department_id`)
) ENGINE=InnoDB;

-- =============================================
-- COURSE ASSIGNMENTS (Lecturer -> Course)
-- =============================================
CREATE TABLE `course_assignments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT NOT NULL,
    `lecturer_id` INT NOT NULL,
    `academic_year` VARCHAR(20) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uk_course_lecturer` (`course_id`, `lecturer_id`),
    INDEX `idx_assignment_course` (`course_id`),
    INDEX `idx_assignment_lecturer` (`lecturer_id`)
) ENGINE=InnoDB;

-- =============================================
-- ENROLLMENTS (Student -> Course)
-- =============================================
CREATE TABLE `enrollments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `academic_year` VARCHAR(20) DEFAULT NULL,
    `semester` ENUM('1','2') DEFAULT '1',
    `status` ENUM('active','dropped','completed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uk_student_course` (`student_id`, `course_id`, `academic_year`),
    INDEX `idx_enrollment_student` (`student_id`),
    INDEX `idx_enrollment_course` (`course_id`)
) ENGINE=InnoDB;

-- =============================================
-- TIMETABLE TABLE
-- =============================================
CREATE TABLE `timetable` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT NOT NULL,
    `lecturer_id` INT NOT NULL,
    `day_of_week` ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `room` VARCHAR(50) DEFAULT NULL,
    `semester` ENUM('1','2') DEFAULT '1',
    `academic_year` VARCHAR(20) DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers`(`id`) ON DELETE CASCADE,
    INDEX `idx_timetable_day` (`day_of_week`),
    INDEX `idx_timetable_course` (`course_id`),
    INDEX `idx_timetable_lecturer` (`lecturer_id`)
) ENGINE=InnoDB;

-- =============================================
-- ATTENDANCE SESSIONS
-- =============================================
CREATE TABLE `attendance_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT NOT NULL,
    `lecturer_id` INT NOT NULL,
    `timetable_id` INT DEFAULT NULL,
    `session_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME DEFAULT NULL,
    `late_after_minutes` INT DEFAULT 15,
    `method` ENUM('manual','pin','qr','mixed') DEFAULT 'manual',
    `status` ENUM('open','closed') DEFAULT 'open',
    `pin_code` VARCHAR(10) DEFAULT NULL,
    `qr_token` VARCHAR(255) DEFAULT NULL,
    `total_present` INT DEFAULT 0,
    `total_absent` INT DEFAULT 0,
    `total_late` INT DEFAULT 0,
    `total_excused` INT DEFAULT 0,
    `notes` TEXT DEFAULT NULL,
    `auto_close_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`timetable_id`) REFERENCES `timetable`(`id`) ON DELETE SET NULL,
    INDEX `idx_session_course` (`course_id`),
    INDEX `idx_session_date` (`session_date`),
    INDEX `idx_session_status` (`status`),
    INDEX `idx_session_lecturer` (`lecturer_id`)
) ENGINE=InnoDB;

-- =============================================
-- ATTENDANCE RECORDS
-- =============================================
CREATE TABLE `attendance_records` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `student_id` INT NOT NULL,
    `status` ENUM('present','absent','late','excused') DEFAULT 'absent',
    `check_in_time` DATETIME DEFAULT NULL,
    `method` ENUM('manual','pin','qr') DEFAULT 'manual',
    `marked_by` INT DEFAULT NULL,
    `remarks` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`marked_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `uk_session_student` (`session_id`, `student_id`),
    INDEX `idx_record_session` (`session_id`),
    INDEX `idx_record_student` (`student_id`),
    INDEX `idx_record_status` (`status`)
) ENGINE=InnoDB;

-- =============================================
-- NOTIFICATIONS TABLE
-- =============================================
CREATE TABLE `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `type` ENUM('info','warning','danger','success') DEFAULT 'info',
    `is_read` TINYINT(1) DEFAULT 0,
    `link` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_notif_user` (`user_id`),
    INDEX `idx_notif_read` (`is_read`)
) ENGINE=InnoDB;

-- =============================================
-- AUDIT LOGS TABLE
-- =============================================
CREATE TABLE `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `table_name` VARCHAR(100) DEFAULT NULL,
    `record_id` INT DEFAULT NULL,
    `old_values` JSON DEFAULT NULL,
    `new_values` JSON DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_log_user` (`user_id`),
    INDEX `idx_log_action` (`action`),
    INDEX `idx_log_created` (`created_at`)
) ENGINE=InnoDB;

-- =============================================
-- SETTINGS TABLE
-- =============================================
CREATE TABLE `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT DEFAULT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =============================================
-- SEED DATA
-- =============================================

-- Roles
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'admin', 'System Administrator'),
(2, 'lecturer', 'Lecturer/Instructor'),
(3, 'student', 'Student');

-- Default Admin User (password: Admin@123)
INSERT INTO `users` (`email`, `password`, `role_id`, `first_name`, `last_name`, `phone`, `status`) VALUES
('admin@system.com', '$2y$10$H9JbVrOBSBZA5mMCJ/TMpu3dw7pfrAP8Tx8vxjlMsUGuEd0/2iRli', 1, 'System', 'Administrator', '+254700000000', 'active');

-- Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `description`) VALUES
('site_name', 'Smart Lecture Attendance', 'System name'),
('late_threshold_minutes', '15', 'Minutes after which a student is marked late'),
('max_login_attempts', '5', 'Maximum login attempts before lockout'),
('lockout_duration_minutes', '30', 'Account lockout duration in minutes'),
('attendance_auto_close', '1', 'Auto close attendance after class ends'),
('low_attendance_threshold', '75', 'Percentage below which low attendance alert triggers'),
('academic_year', '2025/2026', 'Current academic year'),
('current_semester', '1', 'Current semester'),
('allow_student_registration', '0', 'Allow students to self-register'),
('smtp_host', '', 'SMTP host for emails'),
('smtp_port', '587', 'SMTP port'),
('smtp_user', '', 'SMTP username'),
('smtp_pass', '', 'SMTP password'),
('theme', 'light', 'Default theme');

-- Sample Departments
INSERT INTO `departments` (`name`, `code`, `head_of_dept`) VALUES
('Computer Science', 'CS', 'Prof. James Mwangi'),
('Information Technology', 'IT', 'Dr. Sarah Ochieng'),
('Electrical Engineering', 'EE', 'Prof. Peter Kamau'),
('Business Administration', 'BA', 'Dr. Alice Wanjiku');

-- Sample Lecturer Users (password: Lecturer@123)
INSERT INTO `users` (`email`, `password`, `role_id`, `first_name`, `last_name`, `phone`, `status`) VALUES
('john.doe@university.ac.ke', '$2y$10$zD5SPGWZ3IHNttRdsE4N4eKldNiHjoWr6/HxaYT96.VC23VIXYkT2', 2, 'John', 'Doe', '+254711000001', 'active'),
('jane.smith@university.ac.ke', '$2y$10$zD5SPGWZ3IHNttRdsE4N4eKldNiHjoWr6/HxaYT96.VC23VIXYkT2', 2, 'Jane', 'Smith', '+254711000002', 'active'),
('michael.ouma@university.ac.ke', '$2y$10$zD5SPGWZ3IHNttRdsE4N4eKldNiHjoWr6/HxaYT96.VC23VIXYkT2', 2, 'Michael', 'Ouma', '+254711000003', 'active');

-- Lecturer profiles
INSERT INTO `lecturers` (`user_id`, `staff_id`, `department_id`, `title`, `specialization`, `qualification`, `date_joined`) VALUES
(2, 'LEC001', 1, 'Dr.', 'Artificial Intelligence', 'PhD Computer Science', '2020-01-15'),
(3, 'LEC002', 2, 'Prof.', 'Cybersecurity', 'PhD Information Security', '2018-06-01'),
(4, 'LEC003', 3, 'Mr.', 'Power Systems', 'MSc Electrical Engineering', '2021-09-01');

-- Sample Courses
INSERT INTO `courses` (`code`, `name`, `credit_units`, `department_id`, `semester`, `year_of_study`) VALUES
('CS101', 'Introduction to Programming', 4, 1, '1', 1),
('CS201', 'Data Structures & Algorithms', 4, 1, '1', 2),
('CS301', 'Artificial Intelligence', 3, 1, '2', 3),
('IT101', 'Fundamentals of IT', 3, 2, '1', 1),
('IT201', 'Network Security', 3, 2, '2', 2),
('EE101', 'Circuit Analysis', 4, 3, '1', 1),
('BA101', 'Principles of Management', 3, 4, '1', 1);

-- Course Assignments
INSERT INTO `course_assignments` (`course_id`, `lecturer_id`, `academic_year`) VALUES
(1, 1, '2025/2026'),
(2, 1, '2025/2026'),
(3, 1, '2025/2026'),
(4, 2, '2025/2026'),
(5, 2, '2025/2026'),
(6, 3, '2025/2026');

-- Sample Student Users (password: Student@123)
INSERT INTO `users` (`email`, `password`, `role_id`, `first_name`, `last_name`, `phone`, `status`) VALUES
('alice.njeri@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Alice', 'Njeri', '+254722000001', 'active'),
('bob.kipchoge@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Bob', 'Kipchoge', '+254722000002', 'active'),
('carol.akinyi@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Carol', 'Akinyi', '+254722000003', 'active'),
('david.mutua@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'David', 'Mutua', '+254722000004', 'active'),
('eve.wambui@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Eve', 'Wambui', '+254722000005', 'active'),
('frank.odhiambo@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Frank', 'Odhiambo', '+254722000006', 'active'),
('grace.chebet@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Grace', 'Chebet', '+254722000007', 'active'),
('henry.karanja@student.ac.ke', '$2y$10$xB8DWMN3J.lpne7QZI/gO.0ZYiJHvKJR87NEke35IHJpvHOVnPJie', 3, 'Henry', 'Karanja', '+254722000008', 'active');

-- Student profiles
INSERT INTO `students` (`user_id`, `student_id`, `department_id`, `year_of_study`, `pin_code`, `gender`, `enrollment_date`) VALUES
(5, 'STU2025001', 1, 1, '1234', 'Female', '2025-09-01'),
(6, 'STU2025002', 1, 1, '2345', 'Male', '2025-09-01'),
(7, 'STU2025003', 1, 2, '3456', 'Female', '2024-09-01'),
(8, 'STU2025004', 2, 1, '4567', 'Male', '2025-09-01'),
(9, 'STU2025005', 2, 2, '5678', 'Female', '2024-09-01'),
(10, 'STU2025006', 3, 1, '6789', 'Male', '2025-09-01'),
(11, 'STU2025007', 1, 3, '7890', 'Female', '2023-09-01'),
(12, 'STU2025008', 1, 2, '8901', 'Male', '2024-09-01');

-- Enrollments
INSERT INTO `enrollments` (`student_id`, `course_id`, `academic_year`, `semester`, `status`) VALUES
(1, 1, '2025/2026', '1', 'active'),
(2, 1, '2025/2026', '1', 'active'),
(3, 2, '2025/2026', '1', 'active'),
(4, 4, '2025/2026', '1', 'active'),
(5, 4, '2025/2026', '1', 'active'),
(5, 5, '2025/2026', '2', 'active'),
(6, 6, '2025/2026', '1', 'active'),
(7, 3, '2025/2026', '2', 'active'),
(8, 2, '2025/2026', '1', 'active'),
(1, 2, '2025/2026', '1', 'active'),
(2, 2, '2025/2026', '1', 'active');

-- Timetable
INSERT INTO `timetable` (`course_id`, `lecturer_id`, `day_of_week`, `start_time`, `end_time`, `room`, `semester`, `academic_year`) VALUES
(1, 1, 'Monday', '08:00:00', '10:00:00', 'LH1', '1', '2025/2026'),
(1, 1, 'Wednesday', '08:00:00', '10:00:00', 'LH1', '1', '2025/2026'),
(2, 1, 'Tuesday', '10:00:00', '12:00:00', 'LH2', '1', '2025/2026'),
(2, 1, 'Thursday', '10:00:00', '12:00:00', 'LH2', '1', '2025/2026'),
(3, 1, 'Friday', '14:00:00', '16:00:00', 'LH3', '2', '2025/2026'),
(4, 2, 'Monday', '10:00:00', '12:00:00', 'LH4', '1', '2025/2026'),
(5, 2, 'Wednesday', '14:00:00', '16:00:00', 'LAB1', '2', '2025/2026'),
(6, 3, 'Tuesday', '08:00:00', '10:00:00', 'ENG1', '1', '2025/2026');

-- Sample Notifications
INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`) VALUES
(1, 'Welcome to Smart Attendance', 'System has been set up successfully. Start by adding departments and courses.', 'success'),
(2, 'Account Created', 'Your lecturer account has been created. You can now manage attendance for your courses.', 'info');
