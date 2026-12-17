-- ============================================================================
-- Integrated College Management & Student Services Portal
-- MySQL / MariaDB Schema & Sample Data
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `college_portal_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `college_portal_db`;

-- 1. Courses Reference Table
CREATE TABLE IF NOT EXISTS `Courses` (
    `course_id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_code` VARCHAR(20) NOT NULL UNIQUE,
    `course_name` VARCHAR(120) NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `duration_years` TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `total_fee` DECIMAL(10, 2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Students Table
CREATE TABLE IF NOT EXISTS `Students` (
    `student_id` INT AUTO_INCREMENT PRIMARY KEY,
    `register_no` VARCHAR(30) NOT NULL UNIQUE,
    `student_name` VARCHAR(120) NOT NULL,
    `dob` DATE NOT NULL,
    `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `mobile` VARCHAR(20) NOT NULL,
    `address` TEXT NOT NULL,
    `course_id` INT NOT NULL,
    `study_mode` ENUM('Full-Time', 'Part-Time', 'Online', 'Hybrid') NOT NULL DEFAULT 'Full-Time',
    `total_fee` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_students_course`
        FOREIGN KEY (`course_id`) REFERENCES `Courses`(`course_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Admissions Table
CREATE TABLE IF NOT EXISTS `Admissions` (
    `admission_id` INT AUTO_INCREMENT PRIMARY KEY,
    `application_no` VARCHAR(30) NOT NULL UNIQUE,
    `student_id` INT NOT NULL,
    `qualifying_exam` VARCHAR(120) NOT NULL,
    `percentage_cgpa` VARCHAR(30) NOT NULL,
    `course_id` INT NOT NULL,
    `study_mode` ENUM('Full-Time', 'Part-Time', 'Online', 'Hybrid') NOT NULL DEFAULT 'Full-Time',
    `admission_status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    `remarks` VARCHAR(255) NULL,
    `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_admissions_student`
        FOREIGN KEY (`student_id`) REFERENCES `Students`(`student_id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_admissions_course`
        FOREIGN KEY (`course_id`) REFERENCES `Courses`(`course_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. FeePayments Table
CREATE TABLE IF NOT EXISTS `FeePayments` (
    `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
    `receipt_no` VARCHAR(30) NOT NULL UNIQUE,
    `student_id` INT NOT NULL,
    `amount_paid` DECIMAL(10, 2) NOT NULL,
    `payment_method` ENUM('UPI', 'Debit Card', 'Credit Card', 'Net Banking', 'Bank Challan') NOT NULL,
    `transaction_ref` VARCHAR(50) NOT NULL UNIQUE,
    `payment_status` ENUM('Completed', 'Pending', 'Failed') NOT NULL DEFAULT 'Completed',
    `notes` VARCHAR(255) NULL,
    `paid_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_feepayments_student`
        FOREIGN KEY (`student_id`) REFERENCES `Students`(`student_id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. LeaveApplications Table
CREATE TABLE IF NOT EXISTS `LeaveApplications` (
    `leave_id` INT AUTO_INCREMENT PRIMARY KEY,
    `leave_ref_no` VARCHAR(30) NOT NULL UNIQUE,
    `student_id` INT NOT NULL,
    `leave_type` ENUM('Medical Leave', 'Personal Leave', 'On-Duty / Academic', 'Emergency Leave') NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `reason` TEXT NOT NULL,
    `leave_status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_leave_student`
        FOREIGN KEY (`student_id`) REFERENCES `Students`(`student_id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. StudentProfiles Table
CREATE TABLE IF NOT EXISTS `StudentProfiles` (
    `profile_id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL UNIQUE,
    `guardian_name` VARCHAR(120) NULL,
    `guardian_phone` VARCHAR(20) NULL,
    `blood_group` VARCHAR(10) NULL,
    `emergency_contact` VARCHAR(120) NULL,
    `hostel_required` ENUM('Yes', 'No') NOT NULL DEFAULT 'No',
    `bio_notes` TEXT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_profiles_student`
        FOREIGN KEY (`student_id`) REFERENCES `Students`(`student_id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data (Idempotent Inserts)
-- ============================================================================

INSERT IGNORE INTO `Courses` (`course_id`, `course_code`, `course_name`, `department`, `duration_years`, `total_fee`) VALUES
(1, 'CSE-101', 'B.Tech Computer Science & Engineering', 'School of Computing', 4, 85000.00),
(2, 'IT-102', 'B.Sc Information Technology', 'Department of IT', 3, 60000.00),
(3, 'BCA-103', 'Bachelor of Computer Applications (BCA)', 'Computer Applications', 3, 55000.00),
(4, 'MCA-201', 'Master of Computer Applications (MCA)', 'Computer Applications', 2, 75000.00),
(5, 'MBA-202', 'Master of Business Administration (MBA)', 'School of Management', 2, 90000.00);

INSERT IGNORE INTO `Students`
(`student_id`, `register_no`, `student_name`, `dob`, `gender`, `email`, `mobile`, `address`, `course_id`, `study_mode`, `total_fee`)
VALUES
(1, 'REG-2026-0001', 'Aarav Sharma', '2005-08-14', 'Male', 'aarav.sharma@jyothyit.ac.in', '9876543210', '42MG Road, Indiranagar, Bengaluru, Karnataka 560038', 1, 'Full-Time', 85000.00),
(2, 'REG-2026-0002', 'Ananya Nair', '2006-03-22', 'Female', 'ananya.nair@jyothyit.ac.in', '9845012345', '18 Marine Drive, Ernakulam, Kochi, Kerala 682031', 3, 'Full-Time', 55000.00);

INSERT IGNORE INTO `Admissions`
(`admission_id`, `application_no`, `student_id`, `qualifying_exam`, `percentage_cgpa`, `course_id`, `study_mode`, `admission_status`, `remarks`)
VALUES
(1, 'APP-2026-0001', 1, '12th Grade / Higher Secondary (CBSE)', '91.4%', 1, 'Full-Time', 'Approved', 'Documents verified and seat confirmed.'),
(2, 'APP-2026-0002', 2, '12th Grade / State Board', '88.5%', 3, 'Full-Time', 'Pending', 'Under initial academic review.');

INSERT IGNORE INTO `FeePayments`
(`payment_id`, `receipt_no`, `student_id`, `amount_paid`, `payment_method`, `transaction_ref`, `payment_status`, `notes`)
VALUES
(1, 'RCPT-2026-0001', 1, 45000.00, 'UPI', 'TXN-SIM-849201', 'Completed', 'First Semester Tuition Installment'),
(2, 'RCPT-2026-0002', 1, 15000.00, 'Net Banking', 'TXN-SIM-849514', 'Completed', 'Laboratory & Library Fee'),
(3, 'RCPT-2026-0003', 2, 25000.00, 'Debit Card', 'TXN-SIM-849902', 'Completed', 'Admission Registration Deposit');

INSERT IGNORE INTO `LeaveApplications`
(`leave_id`, `leave_ref_no`, `student_id`, `leave_type`, `start_date`, `end_date`, `reason`, `leave_status`)
VALUES
(1, 'LV-2026-0001', 1, 'Medical Leave', '2026-11-10', '2026-11-12', 'Seasonal viral fever and medical rest advised by physician.', 'Approved'),
(2, 'LV-2026-0002', 1, 'On-Duty / Academic', '2026-12-20', '2026-12-21', 'Representing college in Inter-University Hackathon Finals.', 'Pending'),
(3, 'LV-2026-0003', 2, 'Personal Leave', '2026-11-28', '2026-11-29', 'Attending family ceremony out of station.', 'Rejected');

INSERT IGNORE INTO `StudentProfiles`
(`profile_id`, `student_id`, `guardian_name`, `guardian_phone`, `blood_group`, `emergency_contact`, `hostel_required`, `bio_notes`)
VALUES
(1, 1, 'Rajesh Sharma', '9876500112', 'O+', 'Meera Sharma (9876500113)', 'Yes', 'Active member of the Coding & Robotics Club.'),
(2, 2, 'Suresh Nair', '9845099887', 'B+', 'Lakshmi Nair (9845099888)', 'No', 'Interested in Web Design and UI/UX systems.');
