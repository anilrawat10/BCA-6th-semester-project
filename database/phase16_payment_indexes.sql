USE gyan_kendra;

CREATE INDEX idx_payments_student_status
ON payments(student_id, status);

CREATE INDEX idx_payments_transaction
ON payments(transaction_id);

CREATE INDEX idx_payments_method
ON payments(payment_method);

CREATE INDEX idx_payments_date
ON payments(payment_date);

CREATE INDEX idx_fees_student_status
ON fees(student_id, status);