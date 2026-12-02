-- ============================================================
-- GYAN KENDRA
-- Education Management System
-- Phase 1 - Database
-- ============================================================

CREATE DATABASE IF NOT EXISTS gyan_kendra
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE gyan_kendra;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. USERS
-- ============================================================

DROP TABLE IF EXISTS chatbot_logs;
DROP TABLE IF EXISTS fee_forecasts;
DROP TABLE IF EXISTS ai_recommendations;
DROP TABLE IF EXISTS attendance_alerts;
DROP TABLE IF EXISTS ai_predictions;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS leave_applications;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS notices;
DROP TABLE IF EXISTS salary;
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS fees;
DROP TABLE IF EXISTS fee_structure;
DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS marks;
DROP TABLE IF EXISTS exam_schedule;
DROP TABLE IF EXISTS exams;
DROP TABLE IF EXISTS assignment_submissions;
DROP TABLE IF EXISTS assignments;
DROP TABLE IF EXISTS attendance_details;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS class_routines;
DROP TABLE IF EXISTS class_subjects;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS academic_sessions;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS users;


CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM('admin', 'student') NOT NULL,

    status ENUM('active', 'inactive', 'blocked')
        NOT NULL DEFAULT 'active',

    last_login DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_users_role (role),
    INDEX idx_users_status (status)
) ENGINE=InnoDB;


-- ============================================================
-- 2. ADMINS
-- ============================================================

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL UNIQUE,

    admin_id VARCHAR(50) NOT NULL UNIQUE,

    full_name VARCHAR(150) NOT NULL,

    phone VARCHAR(30),

    email VARCHAR(150) NOT NULL,

    profile_photo VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_admin_name (full_name)
) ENGINE=InnoDB;


-- ============================================================
-- 3. ACADEMIC SESSIONS
-- ============================================================

CREATE TABLE academic_sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    session_name VARCHAR(50) NOT NULL UNIQUE,

    start_date DATE NOT NULL,

    end_date DATE NOT NULL,

    status ENUM('active', 'inactive', 'completed')
        DEFAULT 'inactive',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ============================================================
-- 4. CLASSES
-- ============================================================

CREATE TABLE classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_name VARCHAR(100) NOT NULL,

    section VARCHAR(50) DEFAULT 'A',

    academic_session_id INT UNSIGNED NULL,

    class_teacher VARCHAR(150),

    room VARCHAR(50),

    status ENUM('active', 'inactive')
        DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (academic_session_id)
        REFERENCES academic_sessions(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    UNIQUE KEY unique_class_section_session
        (class_name, section, academic_session_id),

    INDEX idx_class_name (class_name),
    INDEX idx_class_status (status)
) ENGINE=InnoDB;


-- ============================================================
-- 5. STAFF
-- ============================================================

CREATE TABLE staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    staff_id VARCHAR(50) NOT NULL UNIQUE,

    full_name VARCHAR(150) NOT NULL,

    gender ENUM('male', 'female', 'other'),

    phone VARCHAR(30),

    email VARCHAR(150),

    address TEXT,

    position VARCHAR(100),

    join_date DATE,

    salary DECIMAL(12,2) DEFAULT 0.00,

    profile_photo VARCHAR(255),

    status ENUM('active', 'inactive')
        DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_staff_name (full_name),
    INDEX idx_staff_position (position)
) ENGINE=InnoDB;


-- ============================================================
-- 6. STUDENTS
-- ============================================================

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL UNIQUE,

    student_id VARCHAR(50) NOT NULL UNIQUE,

    admission_number VARCHAR(50) NOT NULL UNIQUE,

    full_name VARCHAR(150) NOT NULL,

    gender ENUM('male', 'female', 'other'),

    date_of_birth DATE,

    phone VARCHAR(30),

    email VARCHAR(150),

    address TEXT,

    guardian_name VARCHAR(150),

    guardian_phone VARCHAR(30),

    class_id INT UNSIGNED NULL,

    section VARCHAR(50),

    admission_date DATE,

    profile_photo VARCHAR(255),

    status ENUM(
        'active',
        'inactive',
        'passed_out',
        'transferred'
    ) DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    INDEX idx_student_name (full_name),
    INDEX idx_student_class (class_id),
    INDEX idx_student_status (status),
    INDEX idx_admission_number (admission_number)
) ENGINE=InnoDB;


-- ============================================================
-- 7. SUBJECTS
-- ============================================================

CREATE TABLE subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    subject_code VARCHAR(50) NOT NULL UNIQUE,

    subject_name VARCHAR(150) NOT NULL,

    description TEXT,

    full_marks DECIMAL(8,2) DEFAULT 100,

    pass_marks DECIMAL(8,2) DEFAULT 40,

    status ENUM('active', 'inactive')
        DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_subject_name (subject_name)
) ENGINE=InnoDB;


-- ============================================================
-- 8. CLASS SUBJECT MAPPING
-- ============================================================

CREATE TABLE class_subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NOT NULL,

    teacher_id INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE,

    FOREIGN KEY (teacher_id)
        REFERENCES staff(id)
        ON DELETE SET NULL,

    UNIQUE KEY unique_class_subject
        (class_id, subject_id),

    INDEX idx_class_subject_class (class_id),
    INDEX idx_class_subject_subject (subject_id)
) ENGINE=InnoDB;


-- ============================================================
-- 9. CLASS ROUTINES
-- ============================================================

CREATE TABLE class_routines (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NOT NULL,

    teacher_id INT UNSIGNED NULL,

    day_of_week ENUM(
        'Sunday',
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday'
    ) NOT NULL,

    period INT NOT NULL,

    start_time TIME NOT NULL,

    end_time TIME NOT NULL,

    room VARCHAR(50),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE,

    FOREIGN KEY (teacher_id)
        REFERENCES staff(id)
        ON DELETE SET NULL,

    INDEX idx_routine_class (class_id),
    INDEX idx_routine_day (day_of_week)
) ENGINE=InnoDB;


-- ============================================================
-- 10. ATTENDANCE
-- ============================================================

CREATE TABLE attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NULL,

    attendance_date DATE NOT NULL,

    marked_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE SET NULL,

    FOREIGN KEY (marked_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    UNIQUE KEY unique_attendance_session
        (class_id, subject_id, attendance_date),

    INDEX idx_attendance_date (attendance_date)
) ENGINE=InnoDB;


-- ============================================================
-- 11. ATTENDANCE DETAILS
-- ============================================================

CREATE TABLE attendance_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    attendance_id INT UNSIGNED NOT NULL,

    student_id INT UNSIGNED NOT NULL,

    status ENUM(
        'present',
        'absent',
        'late'
    ) NOT NULL,

    remarks VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (attendance_id)
        REFERENCES attendance(id)
        ON DELETE CASCADE,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_student_attendance
        (attendance_id, student_id),

    INDEX idx_attendance_student (student_id)
) ENGINE=InnoDB;


-- ============================================================
-- 12. ASSIGNMENTS
-- ============================================================

CREATE TABLE assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NOT NULL,

    title VARCHAR(200) NOT NULL,

    description TEXT,

    attachment VARCHAR(255),

    assigned_date DATE NOT NULL,

    deadline DATE NOT NULL,

    submission_enabled BOOLEAN DEFAULT TRUE,

    created_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE,

    FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_assignment_class (class_id),
    INDEX idx_assignment_deadline (deadline)
) ENGINE=InnoDB;


-- ============================================================
-- 13. ASSIGNMENT SUBMISSIONS
-- ============================================================

CREATE TABLE assignment_submissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    assignment_id INT UNSIGNED NOT NULL,

    student_id INT UNSIGNED NOT NULL,

    submission_file VARCHAR(255),

    submission_text TEXT,

    submitted_at DATETIME,

    marks DECIMAL(8,2),

    feedback TEXT,

    status ENUM(
        'pending',
        'submitted',
        'graded',
        'late'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (assignment_id)
        REFERENCES assignments(id)
        ON DELETE CASCADE,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_assignment_student
        (assignment_id, student_id)
) ENGINE=InnoDB;


-- ============================================================
-- 14. EXAMS
-- ============================================================

CREATE TABLE exams (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_name VARCHAR(150) NOT NULL,

    academic_session_id INT UNSIGNED NULL,

    start_date DATE,

    end_date DATE,

    status ENUM(
        'upcoming',
        'ongoing',
        'completed'
    ) DEFAULT 'upcoming',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (academic_session_id)
        REFERENCES academic_sessions(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;


-- ============================================================
-- 15. EXAM SCHEDULE
-- ============================================================

CREATE TABLE exam_schedule (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_id INT UNSIGNED NOT NULL,

    class_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NOT NULL,

    exam_date DATE NOT NULL,

    start_time TIME NOT NULL,

    end_time TIME NOT NULL,

    room VARCHAR(50),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_exam_class_subject
        (exam_id, class_id, subject_id),

    INDEX idx_exam_date (exam_date)
) ENGINE=InnoDB;


-- ============================================================
-- 16. MARKS
-- ============================================================

CREATE TABLE marks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_id INT UNSIGNED NOT NULL,

    student_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NOT NULL,

    full_marks DECIMAL(8,2) NOT NULL,

    obtained_marks DECIMAL(8,2) NOT NULL,

    entered_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE,

    FOREIGN KEY (entered_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    UNIQUE KEY unique_student_exam_subject
        (exam_id, student_id, subject_id),

    INDEX idx_marks_student (student_id),
    INDEX idx_marks_exam (exam_id)
) ENGINE=InnoDB;


-- ============================================================
-- 17. RESULTS
-- ============================================================

CREATE TABLE results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    exam_id INT UNSIGNED NOT NULL,

    total_marks DECIMAL(10,2) DEFAULT 0,

    obtained_marks DECIMAL(10,2) DEFAULT 0,

    percentage DECIMAL(5,2) DEFAULT 0,

    grade VARCHAR(10),

    result_status ENUM(
        'pass',
        'fail',
        'pending'
    ) DEFAULT 'pending',

    published BOOLEAN DEFAULT FALSE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_student_exam
        (student_id, exam_id),

    INDEX idx_result_student (student_id),
    INDEX idx_result_exam (exam_id)
) ENGINE=InnoDB;


-- ============================================================
-- 18. FEE STRUCTURE
-- ============================================================

CREATE TABLE fee_structure (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NULL,

    fee_name VARCHAR(150) NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    frequency ENUM(
        'one_time',
        'monthly',
        'quarterly',
        'yearly',
        'exam',
        'other'
    ) DEFAULT 'monthly',

    description TEXT,

    status ENUM('active', 'inactive')
        DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE SET NULL,

    INDEX idx_fee_class (class_id),
    INDEX idx_fee_name (fee_name)
) ENGINE=InnoDB;


-- ============================================================
-- 19. FEES
-- ============================================================

CREATE TABLE fees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    fee_structure_id INT UNSIGNED NULL,

    invoice_number VARCHAR(100) NOT NULL UNIQUE,

    amount DECIMAL(12,2) NOT NULL,

    due_date DATE,

    description TEXT,

    status ENUM(
        'pending',
        'partial',
        'paid',
        'cancelled'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (fee_structure_id)
        REFERENCES fee_structure(id)
        ON DELETE SET NULL,

    INDEX idx_fees_student (student_id),
    INDEX idx_fees_status (status),
    INDEX idx_fees_due_date (due_date)
) ENGINE=InnoDB;


-- ============================================================
-- 20. PAYMENTS
-- ============================================================

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    fee_id INT UNSIGNED NULL,

    receipt_number VARCHAR(100) NOT NULL UNIQUE,

    transaction_id VARCHAR(150) UNIQUE,

    amount DECIMAL(12,2) NOT NULL,

    payment_method ENUM(
        'cash',
        'bank',
        'esewa',
        'khalti',
        'other'
    ) NOT NULL,

    gateway_reference VARCHAR(255),

    payment_status ENUM(
        'pending',
        'successful',
        'failed',
        'refunded'
    ) DEFAULT 'pending',

    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,

    verified_at DATETIME NULL,

    verified_by INT UNSIGNED NULL,

    remarks TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (fee_id)
        REFERENCES fees(id)
        ON DELETE SET NULL,

    FOREIGN KEY (verified_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_payment_student (student_id),
    INDEX idx_payment_status (payment_status),
    INDEX idx_payment_date (payment_date),
    INDEX idx_transaction_id (transaction_id)
) ENGINE=InnoDB;


-- ============================================================
-- 21. EXPENSES
-- ============================================================

CREATE TABLE expenses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    category VARCHAR(100) NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    expense_date DATE NOT NULL,

    description TEXT,

    created_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_expense_date (expense_date),
    INDEX idx_expense_category (category)
) ENGINE=InnoDB;


-- ============================================================
-- 22. SALARY
-- ============================================================

CREATE TABLE salary (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    staff_id INT UNSIGNED NOT NULL,

    salary_month DATE NOT NULL,

    basic_salary DECIMAL(12,2) NOT NULL,

    allowance DECIMAL(12,2) DEFAULT 0,

    deduction DECIMAL(12,2) DEFAULT 0,

    net_salary DECIMAL(12,2) NOT NULL,

    payment_date DATE NULL,

    status ENUM(
        'unpaid',
        'paid'
    ) DEFAULT 'unpaid',

    remarks TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id)
        REFERENCES staff(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_staff_salary_month
        (staff_id, salary_month),

    INDEX idx_salary_month (salary_month),
    INDEX idx_salary_status (status)
) ENGINE=InnoDB;


-- ============================================================
-- 23. NOTICES
-- ============================================================

CREATE TABLE notices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(255) NOT NULL,

    description TEXT NOT NULL,

    attachment VARCHAR(255),

    target_type ENUM(
        'all',
        'students',
        'class',
        'staff'
    ) DEFAULT 'all',

    class_id INT UNSIGNED NULL,

    published BOOLEAN DEFAULT FALSE,

    published_at DATETIME NULL,

    created_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE SET NULL,

    FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_notice_published (published),
    INDEX idx_notice_date (published_at)
) ENGINE=InnoDB;


-- ============================================================
-- 24. MESSAGES
-- ============================================================

CREATE TABLE messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    sender_id INT UNSIGNED NOT NULL,

    receiver_id INT UNSIGNED NOT NULL,

    subject VARCHAR(255),

    message TEXT NOT NULL,

    is_read BOOLEAN DEFAULT FALSE,

    read_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (sender_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (receiver_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    INDEX idx_message_receiver (receiver_id),
    INDEX idx_message_read (is_read)
) ENGINE=InnoDB;


-- ============================================================
-- 25. LEAVE APPLICATIONS
-- ============================================================

CREATE TABLE leave_applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    leave_type VARCHAR(100) NOT NULL,

    start_date DATE NOT NULL,

    end_date DATE NOT NULL,

    reason TEXT NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'pending',

    admin_remark TEXT,

    reviewed_by INT UNSIGNED NULL,

    reviewed_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (reviewed_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_leave_student (student_id),
    INDEX idx_leave_status (status)
) ENGINE=InnoDB;


-- ============================================================
-- 26. DOCUMENTS
-- ============================================================

CREATE TABLE documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    document_type VARCHAR(100) NOT NULL,

    document_title VARCHAR(255) NOT NULL,

    file_path VARCHAR(500) NOT NULL,

    file_name VARCHAR(255) NOT NULL,

    mime_type VARCHAR(100),

    file_size INT UNSIGNED,

    uploaded_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (uploaded_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_document_student (student_id),
    INDEX idx_document_type (document_type)
) ENGINE=InnoDB;


-- ============================================================
-- 27. AI PREDICTIONS
-- ============================================================

CREATE TABLE ai_predictions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    attendance_score DECIMAL(5,2) DEFAULT 0,

    assignment_score DECIMAL(5,2) DEFAULT 0,

    exam_score DECIMAL(5,2) DEFAULT 0,

    performance_score DECIMAL(5,2) DEFAULT 0,

    prediction ENUM(
        'Excellent',
        'Good',
        'Average',
        'At Risk'
    ) NOT NULL,

    model_name VARCHAR(100),

    confidence DECIMAL(5,2) NULL,

    is_demo_data BOOLEAN DEFAULT FALSE,

    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    INDEX idx_ai_prediction_student (student_id),
    INDEX idx_ai_prediction_result (prediction)
) ENGINE=InnoDB;


-- ============================================================
-- 28. ATTENDANCE ALERTS
-- ============================================================

CREATE TABLE attendance_alerts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    attendance_percentage DECIMAL(5,2) NOT NULL,

    risk_level ENUM(
        'Normal',
        'Warning',
        'High Risk'
    ) NOT NULL,

    recommendation TEXT,

    threshold_used DECIMAL(5,2),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    INDEX idx_alert_student (student_id),
    INDEX idx_alert_risk (risk_level)
) ENGINE=InnoDB;


-- ============================================================
-- 29. AI RECOMMENDATIONS
-- ============================================================

CREATE TABLE ai_recommendations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    subject_id INT UNSIGNED NULL,

    recommendation TEXT NOT NULL,

    reason TEXT,

    priority ENUM(
        'low',
        'medium',
        'high'
    ) DEFAULT 'medium',

    is_read BOOLEAN DEFAULT FALSE,

    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE SET NULL,

    INDEX idx_recommendation_student (student_id),
    INDEX idx_recommendation_priority (priority)
) ENGINE=InnoDB;


-- ============================================================
-- 30. FEE FORECASTS
-- ============================================================

CREATE TABLE fee_forecasts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    forecast_month DATE NOT NULL,

    previous_collection DECIMAL(12,2) DEFAULT 0,

    average_collection DECIMAL(12,2) DEFAULT 0,

    estimated_collection DECIMAL(12,2) DEFAULT 0,

    method VARCHAR(100) DEFAULT 'Moving Average',

    is_estimate BOOLEAN DEFAULT TRUE,

    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_forecast_month (forecast_month)
) ENGINE=InnoDB;


-- ============================================================
-- 31. CHATBOT LOGS
-- ============================================================

CREATE TABLE chatbot_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    question TEXT NOT NULL,

    response TEXT NOT NULL,

    data_source VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    INDEX idx_chatbot_user (user_id),
    INDEX idx_chatbot_date (created_at)
) ENGINE=InnoDB;


-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- ============================================================
-- ADMIN USER
-- Email: admin@gyankendra.edu
-- Password: Admin@123
-- ============================================================

INSERT INTO users
(email, password, role, status)
VALUES
(
    'admin@gyankendra.edu',
    '$2y$12$yGMO0hCCO7V8OD5M.qcNI.f2NX1YrOvqZCihwxG3MuNWUCGbldKLS',
    'admin',
    'active'
);


INSERT INTO admins
(user_id, admin_id, full_name, phone, email)
VALUES
(
    1,
    'ADM001',
    'Super Administrator',
    '9800000000',
    'admin@gyankendra.edu'
);


-- ============================================================
-- ACADEMIC SESSION
-- ============================================================

INSERT INTO academic_sessions
(session_name, start_date, end_date, status)
VALUES
(
    '2083/84',
    '2026-07-01',
    '2027-06-30',
    'active'
);


-- ============================================================
-- CLASSES
-- ============================================================

INSERT INTO classes
(class_name, section, academic_session_id, class_teacher, room)
VALUES
('Class 10', 'A', 1, 'Ram Sharma', '101'),
('Class 9', 'A', 1, 'Sita Sharma', '102'),
('Class 8', 'A', 1, 'Hari Prasad', '103');


-- ============================================================
-- SUBJECTS
-- ============================================================

INSERT INTO subjects
(subject_code, subject_name, description, full_marks, pass_marks)
VALUES
('MATH', 'Mathematics', 'Mathematics subject', 100, 40),
('SCI', 'Science', 'Science subject', 100, 40),
('ENG', 'English', 'English subject', 100, 40),
('NEP', 'Nepali', 'Nepali subject', 100, 40),
('COMP', 'Computer Science', 'Computer subject', 100, 40);


-- ============================================================
-- STAFF
-- ============================================================

INSERT INTO staff
(staff_id, full_name, gender, phone, email, position, join_date, salary)
VALUES
(
    'STF001',
    'Ram Sharma',
    'male',
    '9811111111',
    'ram@gyankendra.edu',
    'Mathematics Teacher',
    '2025-04-01',
    35000
),
(
    'STF002',
    'Sita Sharma',
    'female',
    '9822222222',
    'sita@gyankendra.edu',
    'Science Teacher',
    '2025-04-01',
    35000
);


-- ============================================================
-- CLASS SUBJECT MAPPING
-- ============================================================

INSERT INTO class_subjects
(class_id, subject_id, teacher_id)
VALUES
(1, 1, 1),
(1, 2, 2),
(1, 3, 1),
(1, 4, 2),
(1, 5, 1);


-- ============================================================
-- STUDENT USER
-- Email: student@gyankendra.edu
-- Password: Student@123
-- ============================================================

INSERT INTO users
(email, password, role, status)
VALUES
(
    'student@gyankendra.edu',
    '$2y$12$yF6SZZJRdwyr9RmHV8zlJOju7edmRLTg4u4zV0wZ/eG81pIPo/0uK',
    'student',
    'active'
);


-- ============================================================
-- SAMPLE STUDENT
-- ============================================================

INSERT INTO students
(
    user_id,
    student_id,
    admission_number,
    full_name,
    gender,
    date_of_birth,
    phone,
    email,
    address,
    guardian_name,
    guardian_phone,
    class_id,
    section,
    admission_date,
    status
)
VALUES
(
    2,
    'STU001',
    'ADM2026001',
    'Anil Student',
    'male',
    '2010-05-15',
    '9800000001',
    'student@gyankendra.edu',
    'Kathmandu, Nepal',
    'Parent User',
    '9800000002',
    1,
    'A',
    '2026-07-15',
    'active'
);


-- ============================================================
-- FEE STRUCTURE
-- ============================================================

INSERT INTO fee_structure
(class_id, fee_name, amount, frequency, description)
VALUES
(1, 'Admission Fee', 5000, 'one_time', 'Admission charge'),
(1, 'Monthly Fee', 3000, 'monthly', 'Monthly tuition fee'),
(1, 'Exam Fee', 1000, 'exam', 'Examination fee'),
(1, 'Library Fee', 500, 'yearly', 'Library fee');


-- ============================================================
-- SAMPLE FEE
-- ============================================================

INSERT INTO fees
(
    student_id,
    fee_structure_id,
    invoice_number,
    amount,
    due_date,
    description,
    status
)
VALUES
(
    1,
    2,
    'INV-2026-0001',
    3000,
    '2026-09-30',
    'September Monthly Fee',
    'pending'
);


-- ============================================================
-- SAMPLE NOTICE
-- ============================================================

INSERT INTO notices
(
    title,
    description,
    target_type,
    published,
    published_at,
    created_by
)
VALUES
(
    'Welcome to Gyan Kendra',
    'Welcome to the Gyan Kendra Education Management System.',
    'all',
    TRUE,
    NOW(),
    1
);


-- ============================================================
-- SAMPLE EXAM
-- ============================================================

INSERT INTO exams
(
    exam_name,
    academic_session_id,
    start_date,
    end_date,
    status
)
VALUES
(
    'First Terminal Examination',
    1,
    '2026-10-15',
    '2026-10-25',
    'upcoming'
);


-- ============================================================
-- SAMPLE EXAM SCHEDULE
-- ============================================================

INSERT INTO exam_schedule
(
    exam_id,
    class_id,
    subject_id,
    exam_date,
    start_time,
    end_time,
    room
)
VALUES
(
    1,
    1,
    1,
    '2026-10-15',
    '10:00:00',
    '13:00:00',
    '101'
),
(
    1,
    1,
    2,
    '2026-10-17',
    '10:00:00',
    '13:00:00',
    '101'
);


-- ============================================================
-- SAMPLE EXPENSE
-- ============================================================

INSERT INTO expenses
(
    category,
    amount,
    expense_date,
    description,
    created_by
)
VALUES
(
    'Stationery',
    5000,
    '2026-09-01',
    'Purchase of school stationery',
    1
);


-- ============================================================
-- SAMPLE AI DATA
-- ============================================================

INSERT INTO ai_predictions
(
    student_id,
    attendance_score,
    assignment_score,
    exam_score,
    performance_score,
    prediction,
    model_name,
    confidence,
    is_demo_data
)
VALUES
(
    1,
    87.00,
    80.00,
    78.00,
    80.10,
    'Good',
    'Baseline Performance Algorithm',
    NULL,
    TRUE
);


INSERT INTO attendance_alerts
(
    student_id,
    attendance_percentage,
    risk_level,
    recommendation,
    threshold_used
)
VALUES
(
    1,
    87.00,
    'Normal',
    'Continue maintaining regular attendance.',
    75.00
);


INSERT INTO ai_recommendations
(
    student_id,
    subject_id,
    recommendation,
    reason,
    priority
)
VALUES
(
    1,
    1,
    'Continue practicing Mathematics regularly.',
    'The recommendation is based on the student performance data available to the system.',
    'medium'
);


-- ============================================================
-- RESET FOREIGN KEY CHECK
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
-- END OF GYAN KENDRA DATABASE
-- ============================================================