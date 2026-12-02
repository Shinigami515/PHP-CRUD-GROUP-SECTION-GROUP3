<<<<<<< HEAD
# Student Information Management System

A PHP and MySQL CRUD application for the Group Laboratory Activity. It demonstrates Create, Read, Update, and Delete operations for student records.

## Technology
- PHP 8 or later
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- XAMPP (Apache and MySQL)

## Installation using XAMPP
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the `student_information_management_system` folder into `C:\xampp\htdocs\` (Windows) or the equivalent XAMPP `htdocs` directory.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Select **Import**, choose `database.sql`, and run the import. Alternatively, paste the SQL into the SQL tab.
6. Check the database settings in `db.php`. The default XAMPP username is `root` and the default password is blank. Change these if your setup differs.
7. Open `http://localhost/student_information_management_system/` in your browser.

## Main files
- `database.sql` — creates the database and students table.
- `db.php` — PDO database connection shared by all pages.
- `create.php` and `add.php` — display and process the Create form (Member 1).
- `index.php` and `read.php` — list, search, and view student records (Member 2).
- `edit.php` and `update.php` — edit and save existing records (Member 3).
- `delete.php` — delete records after confirmation (Member 4).
- `functions.php` — shared escaping, session, flash-message, and CSRF helpers.
- `assets/` — CSS and JavaScript resources.

## Suggested division for four members
1. **Member 1 — Database Design and CREATE:** `database.sql`, `db.php`, `create.php`, `add.php`, `student_form_fields.php`.
2. **Member 2 — READ:** `index.php`, `read.php`, and the search/listing functionality.
3. **Member 3 — UPDATE:** `edit.php`, `update.php`.
4. **Member 4 — DELETE and Integration:** `delete.php`, shared layout/assets, integration checks, and testing documentation.

All members should review the complete application, test their assigned features, and contribute their own commits to the group's GitHub repository.

## Test checklist
- Add a student using all required fields.
- Try leaving a required field empty.
- Try entering an invalid email address.
- Try adding a duplicate student number or email.
- Confirm the student appears in the list.
- Search by student number, name, email, and course.
- Open a student's View page.
- Edit a student's details and verify the changes.
- Delete a student and confirm the record disappears.
- Check that the delete confirmation appears before deletion.

## Notes
- This is a classroom starter project, not a production student-record platform. Before real deployment, add authentication and role-based authorization, HTTPS, backups, and stronger operational protections.
- Bootstrap is loaded from its public CDN, so an internet connection is needed for Bootstrap styling unless the files are downloaded locally.
=======
# PHP-CRUD-GROUP-SECTION-GROUP3
# Student Information Management System

## Project Description
A PHP and MySQL-based web application for managing student records using CRUD operations.

## Group Information
- Group Number: 3
- Section: 3H

## Group Members and Responsibilities
Member  Responsibility 
- Member 1 – [numi] - Database and CREATE 
- Member 2 – Dagmil, Ernest Angelo A. - READ and SEARCH 
- Member 3 – Bilibli, Jethro D. - UPDATE 
- Member 4 – Tabarrejo, Van Laurenz V. - DELETE and Integration 

## Technologies Used
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- XAMPP



>>>>>>> 8ad1794956f15653542d2c6cd8766b04011f7217
