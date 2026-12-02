USE gyan_kendra;


-- =====================================================
-- AI RECOMMENDATIONS
-- =====================================================

CREATE TABLE IF NOT EXISTS ai_recommendations (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    recommendation_type VARCHAR(50) NOT NULL,

    priority ENUM(
        'low',
        'medium',
        'high'
    ) NOT NULL DEFAULT 'low',

    title VARCHAR(200) NOT NULL,

    recommendation TEXT NOT NULL,

    attendance_percentage DECIMAL(5,2)
        NOT NULL DEFAULT 0,

    assignment_percentage DECIMAL(5,2)
        NOT NULL DEFAULT 0,

    exam_percentage DECIMAL(5,2)
        NOT NULL DEFAULT 0,

    is_read TINYINT(1)
        NOT NULL DEFAULT 0,

    created_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_ai_rec_student (
        student_id
    ),

    INDEX idx_ai_rec_priority (
        priority
    ),

    INDEX idx_ai_rec_type (
        recommendation_type
    ),

    INDEX idx_ai_rec_created (
        created_at
    ),

    CONSTRAINT fk_ai_rec_student

        FOREIGN KEY (student_id)

        REFERENCES students(id)

        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- ATTENDANCE ALERTS
-- =====================================================

CREATE TABLE IF NOT EXISTS attendance_alerts (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    attendance_percentage DECIMAL(5,2)
        NOT NULL DEFAULT 0,

    risk_level ENUM(
        'normal',
        'warning',
        'high'
    ) NOT NULL DEFAULT 'normal',

    message TEXT NOT NULL,

    status ENUM(
        'active',
        'resolved'
    ) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_attendance_alert_student (
        student_id
    ),

    INDEX idx_attendance_alert_risk (
        risk_level
    ),

    INDEX idx_attendance_alert_status (
        status
    ),

    CONSTRAINT fk_attendance_alert_student

        FOREIGN KEY (student_id)

        REFERENCES students(id)

        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;