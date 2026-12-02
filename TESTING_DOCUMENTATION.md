# Testing Documentation
## Student Information Management System

**Project:** PHP and MySQL Student Information Management System  
**Environment:** XAMPP (Apache and MySQL), PHP, MySQL/MariaDB, Bootstrap

> Complete this document while testing the application. Record the actual result and attach genuine screenshots from your running system. Do not mark a test as passed unless you have performed it.

## Test cases

| No. | Feature | Test procedure | Expected result | Actual result / Status |
|---|---|---|---|---|
| 1 | Database connection | Start Apache and MySQL, then open the application. | The student list page loads without a database connection error. | To be completed |
| 2 | CREATE | Open Add Student, enter valid required details, and save. | A success message appears and the new student is listed. | To be completed |
| 3 | Required-field validation | Submit the Add Student form with a required field empty. | The browser/form validation prevents incomplete submission. | To be completed |
| 4 | Duplicate validation | Try adding a student number or email already in use. | The application displays a duplicate-value error. | To be completed |
| 5 | READ | Open the student list and select View for a student. | Student records and the selected student's details are displayed. | To be completed |
| 6 | SEARCH | Search using a student number, name, email, or course. | Matching records are displayed. | To be completed |
| 7 | UPDATE | Edit an existing student's details and save. | A success message appears and the updated values are displayed. | To be completed |
| 8 | DELETE confirmation | Click Delete for a student. | A confirmation prompt appears before deletion. | To be completed |
| 9 | DELETE result | Confirm deletion. | The student is removed from the list and database. | To be completed |
| 10 | Cancel deletion | Click Delete, then cancel the confirmation prompt. | The student record remains in the list and database. | To be completed |

## Screenshot evidence checklist

Capture screenshots from the actual application running in your browser:

1. **Member 1 — successful insertion:** Add Student form with sample details before saving, then the success message/list showing the inserted record.
2. **Member 2 — displayed records:** Student list showing several records.
3. **Member 2 — searched records:** Search field with a search term and the matching result.
4. **Member 3 — edited record:** Edit form showing changed information and the updated record after saving.
5. **Member 3 — database proof:** phpMyAdmin `students` table showing the updated value.
6. **Member 4 — deletion confirmation:** Browser confirmation prompt before deletion.
7. **Member 4 — deletion result:** Student list after confirming deletion, with the deleted record no longer present.

Use fictional student data for testing. Avoid screenshots containing real students' personal information.

## Notes
- `index.php` contains both the READ listing and SEARCH functionality; a separate `search.php` file is not required by the supplied implementation.
- `read.php` provides an individual student detail view.
- `delete.php` processes deletion through a POST request and uses a confirmation prompt in the listing page.
- This document is a test template. Fill in actual results and attach screenshots before submission.
