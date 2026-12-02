<?php
$pageTitle = 'Add Student';
require 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h2 mb-0">Add New Student</h1>
      <a href="index.php" class="btn btn-outline-secondary">Back to List</a>
    </div>
    <div class="card shadow-sm"><div class="card-body p-4">
      <form method="post" action="add.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php require 'student_form_fields.php'; ?>
        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-primary">Save Student</button>
          <a href="index.php" class="btn btn-light">Cancel</a>
        </div>
      </form>
    </div></div>
  </div>
</div>
<?php require 'footer.php'; ?>
