<?php
require_once 'db.php';
require_once 'functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { redirect_with_message('Invalid student record.', 'danger'); }
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) { redirect_with_message('Student record not found.', 'danger'); }
$pageTitle = 'View Student';
require 'header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">Student Details</h1>
    <a href="index.php" class="btn btn-outline-secondary">Back to List</a>
  </div>
  <div class="card shadow-sm"><div class="card-body p-4">
    <dl class="row mb-0">
      <?php
      $labels = [
        'student_number'=>'Student Number','first_name'=>'First Name','last_name'=>'Last Name',
        'email'=>'Email','phone'=>'Phone','course'=>'Course / Program','year_level'=>'Year Level',
        'address'=>'Address','created_at'=>'Date Added','updated_at'=>'Last Updated'
      ];
      foreach ($labels as $key=>$label):
      ?>
        <dt class="col-sm-4"><?= e($label) ?></dt>
        <dd class="col-sm-8"><?= nl2br(e($student[$key])) ?: '<span class="text-secondary">—</span>' ?></dd>
      <?php endforeach; ?>
    </dl>
    <a href="edit.php?id=<?= (int)$student['id'] ?>" class="btn btn-primary mt-3">Edit Student</a>
  </div></div>
</div></div>
<?php require 'footer.php'; ?>
