USE gyan_kendra;

-- ============================================================
-- CLASSES
-- ============================================================

CREATE TABLE IF NOT EXISTS classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    section VARCHAR(50) DEFAULT NULL,
    academic_session VARCHAR(50) DEFAULT NULL,
    class_teacher VARCHAR(150) DEFAULT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_classes_status (status)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- SUBJECTS
-- ============================================================

CREATE TABLE IF NOT EXISTS subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(50) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_subject_code (code),
    INDEX idx_subject_status (status)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- CLASS SUBJECTS
-- ============================================================

CREATE TABLE IF NOT EXISTS class_subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,

    teacher_id INT UNSIGNED DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_class_subject (
        class_id,
        subject_id
    ),

    INDEX idx_cs_class (class_id),
    INDEX idx_cs_subject (subject_id),

    CONSTRAINT fk_cs_class
        FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_cs_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- ATTENDANCE
-- One record = one attendance session
-- ============================================================

CREATE TABLE IF NOT EXISTS attendance (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    class_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,

    attendance_date DATE NOT NULL,

    period VARCHAR(50) DEFAULT NULL,
    remarks VARCHAR(255) DEFAULT NULL,

    created_by INT UNSIGNED DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_attendance_session (
        class_id,
        subject_id,
        attendance_date,
        period
    ),

    INDEX idx_attendance_date (
        attendance_date
    ),

    INDEX idx_attendance_class (
        class_id
    ),

    INDEX idx_attendance_subject (
        subject_id
    ),

    CONSTRAINT fk_attendance_class
        FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_attendance_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- ATTENDANCE DETAILS
-- One record = one student's attendance
-- ============================================================

CREATE TABLE IF NOT EXISTS attendance_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    attendance_id BIGINT UNSIGNED NOT NULL,

    student_id INT UNSIGNED NOT NULL,

    status ENUM(
        'present',
        'absent',
        'late',
        'leave'
    ) NOT NULL DEFAULT 'present',

    remarks VARCHAR(255) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_attendance_student (
        attendance_id,
        student_id
    ),

    INDEX idx_ad_student (
        student_id
    ),

    INDEX idx_ad_status (
        status
    ),

    CONSTRAINT fk_ad_attendance
        FOREIGN KEY (attendance_id)
        REFERENCES attendance(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_ad_student
        FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;