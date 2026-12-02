<?php
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}
verify_csrf();

$student = [
    'student_number' => trim($_POST['student_number'] ?? ''),
    'first_name' => trim($_POST['first_name'] ?? ''),
    'last_name' => trim($_POST['last_name'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
    'course' => trim($_POST['course'] ?? ''),
    'year_level' => trim($_POST['year_level'] ?? ''),
    'address' => trim($_POST['address'] ?? ''),
];

$allowedYears = ['1st Year','2nd Year','3rd Year','4th Year','5th Year'];
if (!$student['student_number'] || !$student['first_name'] || !$student['last_name'] ||
    !$student['email'] || !$student['course'] || !in_array($student['year_level'], $allowedYears, true) ||
    !filter_var($student['email'], FILTER_VALIDATE_EMAIL)) {
    redirect_with_message('Please complete all required fields and enter a valid email address.', 'danger');
}

try {
    $stmt = $pdo->prepare("INSERT INTO students
      (student_number, first_name, last_name, email, phone, course, year_level, address)
      VALUES (:student_number, :first_name, :last_name, :email, :phone, :course, :year_level, :address)");
    $stmt->execute($student);
    redirect_with_message('Student record added successfully.');
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        redirect_with_message('Student number or email already exists. Please use a unique value.', 'danger');
    }
    redirect_with_message('Unable to save the student record. Please check your input and try again.', 'danger');
}
