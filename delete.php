<?php
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { redirect_with_message('Invalid student record.', 'danger'); }

$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->rowCount()) {
    redirect_with_message('Student record deleted successfully.');
}
redirect_with_message('Student record was not found.', 'warning');
