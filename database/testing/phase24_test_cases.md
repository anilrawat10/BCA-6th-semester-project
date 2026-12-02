# Gyan Kendra - Phase 24 Test Cases

## Authentication

| ID | Test | Expected | Status |
|---|---|---|---|
| AUTH-001 | Admin login | Admin dashboard | |
| AUTH-002 | Student login | Student dashboard | |
| AUTH-003 | Wrong password | Error | |
| AUTH-004 | Empty email | Validation | |
| AUTH-005 | Empty password | Validation | |
| AUTH-006 | Logout | Session destroyed | |
| AUTH-007 | Session timeout | Login required | |

## Authorization

| ID | Test | Expected | Status |
|---|---|---|---|
| AUTHZ-001 | Student opens admin | Denied | |
| AUTHZ-002 | Admin opens student page | Controlled | |
| AUTHZ-003 | Student changes ID | Own data only | |

## Students

| ID | Test | Expected | Status |
|---|---|---|---|
| STD-001 | Add student | Student created | |
| STD-002 | Edit student | Data updated | |
| STD-003 | Search student | Correct results | |
| STD-004 | Delete/deactivate | Correct status | |
| STD-005 | Invalid photo | Rejected | |

## Fees

| ID | Test | Expected | Status |
|---|---|---|---|
| FEE-001 | Add fee | Fee created | |
| FEE-002 | Collect fee | Payment created | |
| FEE-003 | Partial payment | Balance correct | |
| FEE-004 | Full payment | Balance zero | |
| FEE-005 | Overpayment | Rejected | |
| FEE-006 | Duplicate transaction | Rejected | |

## Attendance

| ID | Test | Expected | Status |
|---|---|---|---|
| ATT-001 | Mark present | Saved | |
| ATT-002 | Mark absent | Saved | |
| ATT-003 | View attendance | Correct percentage | |

## Exams

| ID | Test | Expected | Status |
|---|---|---|---|
| EXM-001 | Create exam | Created | |
| EXM-002 | Schedule exam | Saved | |
| EXM-003 | Enter marks | Saved | |
| EXM-004 | Calculate result | Correct | |

## AI

| ID | Test | Expected | Status |
|---|---|---|---|
| AI-001 | Performance prediction | Result returned | |
| AI-002 | Recommendation | Recommendation returned | |
| AI-003 | Attendance risk | Correct risk | |
| AI-004 | Chatbot | Response returned | |

## Communication

| ID | Test | Expected | Status |
|---|---|---|---|
| COM-001 | Create notice | Notice created | |
| COM-002 | Publish notice | Student can see | |
| COM-003 | Send message | Student receives | |
| COM-004 | Read message | Read status changes | |

## Security

| ID | Test | Expected | Status |
|---|---|---|---|
| SEC-001 | SQL injection | Blocked | |
| SEC-002 | XSS | Escaped | |
| SEC-003 | Missing CSRF | Rejected | |
| SEC-004 | Unauthorized URL | Denied | |
| SEC-005 | Invalid upload | Rejected | |

## Responsive

| ID | Device | Expected | Status |
|---|---|---|---|
| UI-001 | 320px | Usable | |
| UI-002 | 375px | Usable | |
| UI-003 | 768px | Usable | |
| UI-004 | 1366px | Usable | |
| UI-005 | 1920px | Usable | |