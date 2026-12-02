USE gyan_kendra;

-- =========================================================
-- EXAMS
-- =========================================================

CREATE TABLE IF NOT EXISTS exams (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    academic_session VARCHAR(50) NOT NULL,
    exam_date DATE NULL,
    description TEXT NULL,
    status ENUM('draft','published','completed','cancelled')
        NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_exams_session (academic_session),
    INDEX idx_exams_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =========================================================
-- EXAM SCHEDULE
-- =========================================================

CREATE TABLE IF NOT EXISTS exam_schedule (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,

    exam_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,

    room VARCHAR(100) NULL,
    instructions TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_exam_class_subject (
        exam_id,
        class_id,
        subject_id
    ),

    INDEX idx_schedule_exam (exam_id),
    INDEX idx_schedule_class (class_id),
    INDEX idx_schedule_subject (subject_id),

    CONSTRAINT fk_schedule_exam
        FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_schedule_class
        FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_schedule_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =========================================================
-- MARKS
-- =========================================================

CREATE TABLE IF NOT EXISTS marks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,

    marks_obtained DECIMAL(6,2) NOT NULL DEFAULT 0,
    max_marks DECIMAL(6,2) NOT NULL DEFAULT 100,

    remarks VARCHAR(255) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_student_exam_subject (
        exam_id,
        student_id,
        subject_id
    ),

    INDEX idx_marks_exam (exam_id),
    INDEX idx_marks_student (student_id),
    INDEX idx_marks_subject (subject_id),

    CONSTRAINT fk_marks_exam
        FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_marks_student
        FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_marks_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =========================================================
-- RESULTS
-- =========================================================

CREATE TABLE IF NOT EXISTS results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    exam_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,

    total_marks DECIMAL(8,2) NOT NULL DEFAULT 0,
    obtained_marks DECIMAL(8,2) NOT NULL DEFAULT 0,

    percentage DECIMAL(5,2) NOT NULL DEFAULT 0,

    grade VARCHAR(10) NOT NULL DEFAULT 'N/A',

    result_status ENUM('Pass','Fail')
        NOT NULL DEFAULT 'Fail',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_result_exam_student (
        exam_id,
        student_id
    ),

    INDEX idx_results_exam (exam_id),
    INDEX idx_results_student (student_id),

    CONSTRAINT fk_results_exam
        FOREIGN KEY (exam_id)
        REFERENCES exams(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_results_student
        FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;