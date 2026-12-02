USE gyan_kendra;

CREATE TABLE IF NOT EXISTS staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    staff_code VARCHAR(50) NOT NULL UNIQUE,

    full_name VARCHAR(150) NOT NULL,

    gender ENUM(
        'male',
        'female',
        'other'
    ) NOT NULL DEFAULT 'other',

    phone VARCHAR(30) NULL,

    email VARCHAR(150) NULL,

    address VARCHAR(255) NULL,

    department VARCHAR(100) NULL,

    designation VARCHAR(100) NULL,

    joining_date DATE NOT NULL,

    basic_salary DECIMAL(12,2) NOT NULL DEFAULT 0,

    status ENUM(
        'active',
        'inactive'
    ) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_staff_name (full_name),
    INDEX idx_staff_department (department),
    INDEX idx_staff_status (status),
    INDEX idx_staff_joining_date (joining_date)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS salary (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    staff_id INT UNSIGNED NOT NULL,

    salary_month DATE NOT NULL,

    basic_salary DECIMAL(12,2) NOT NULL DEFAULT 0,

    allowance DECIMAL(12,2) NOT NULL DEFAULT 0,

    deduction DECIMAL(12,2) NOT NULL DEFAULT 0,

    net_salary DECIMAL(12,2) NOT NULL DEFAULT 0,

    payment_status ENUM(
        'pending',
        'paid'
    ) NOT NULL DEFAULT 'pending',

    payment_date DATE NULL,

    payment_method ENUM(
        'cash',
        'bank',
        'online',
        'other'
    ) NULL,

    transaction_id VARCHAR(100) NULL,

    remarks TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_staff_salary_month (
        staff_id,
        salary_month
    ),

    INDEX idx_salary_staff (staff_id),
    INDEX idx_salary_month (salary_month),
    INDEX idx_salary_status (payment_status),

    CONSTRAINT fk_salary_staff
        FOREIGN KEY (staff_id)
        REFERENCES staff(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;