USE gyan_kendra;

CREATE TABLE IF NOT EXISTS expenses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    expense_title VARCHAR(200) NOT NULL,

    category VARCHAR(100) NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    expense_date DATE NOT NULL,

    payment_method ENUM(
        'cash',
        'bank',
        'online',
        'other'
    ) NOT NULL DEFAULT 'cash',

    reference_no VARCHAR(100) NULL,

    description TEXT NULL,

    created_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_expense_category (category),
    INDEX idx_expense_date (expense_date),
    INDEX idx_expense_payment_method (payment_method),

    CONSTRAINT fk_expense_created_by
        FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;