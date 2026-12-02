USE gyan_kendra;

CREATE TABLE IF NOT EXISTS chatbot_logs (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    student_id INT UNSIGNED NOT NULL,

    message TEXT NOT NULL,

    response TEXT NOT NULL,

    created_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_chatbot_student (
        student_id
    ),

    INDEX idx_chatbot_created (
        created_at
    ),

    CONSTRAINT fk_chatbot_student

        FOREIGN KEY (student_id)

        REFERENCES students(id)

        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;