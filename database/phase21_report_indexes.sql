USE gyan_kendra;

CREATE INDEX idx_students_class_status
ON students(class_id, status);

CREATE INDEX idx_attendance_student
ON attendance(student_id);

CREATE INDEX idx_attendance_date
ON attendance(attendance_date);

CREATE INDEX idx_fees_student
ON fees(student_id);

CREATE INDEX idx_fees_due_date
ON fees(due_date);

CREATE INDEX idx_payments_student
ON payments(student_id);

CREATE INDEX idx_payments_date
ON payments(payment_date);

CREATE INDEX idx_expenses_date
ON expenses(expense_date);

CREATE INDEX idx_marks_student
ON marks(student_id);

CREATE INDEX idx_results_student
ON results(student_id);