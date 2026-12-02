<?php
require_once 'db.php';
require_once 'functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { redirect_with_message('Invalid student record.', 'danger'); }
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) { redirect_with_message('Student record not found.', 'danger'); }
$pageTitle = 'Edit Student';
require 'header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">Edit Student</h1>
    <a href="index.php" class="btn btn-outline-secondary">Back to List</a>
  </div>
  <div class="card shadow-sm"><div class="card-body p-4">
    <form method="post" action="update.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
      <?php require 'student_form_fields.php'; ?>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="index.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div></div>
</div></div>
<?php require 'footer.php'; ?>
