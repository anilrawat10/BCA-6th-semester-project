USE gyan_kendra;

CREATE INDEX idx_attendance_details_student
ON attendance_details(student_id);

CREATE INDEX idx_assignment_class
ON assignments(class_id);

CREATE INDEX idx_assignment_subject
ON assignments(subject_id);

CREATE INDEX idx_assignment_due_date
ON assignments(due_date);

CREATE INDEX idx_submission_assignment_student
ON assignment_submissions(assignment_id, student_id);

CREATE INDEX idx_exam_schedule_class_date
ON exam_schedule(class_id, exam_date);

CREATE INDEX idx_marks_student_exam
ON marks(student_id, exam_id);

CREATE INDEX idx_results_student_exam
ON results(student_id, exam_id);