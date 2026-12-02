<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label" for="student_number">Student Number <span class="text-danger">*</span></label>
    <input class="form-control" id="student_number" name="student_number" maxlength="30" required value="<?= e($student['student_number'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
    <input class="form-control" type="email" id="email" name="email" maxlength="150" required value="<?= e($student['email'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
    <input class="form-control" id="first_name" name="first_name" maxlength="100" required value="<?= e($student['first_name'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="last_name">Last Name <span class="text-danger">*</span></label>
    <input class="form-control" id="last_name" name="last_name" maxlength="100" required value="<?= e($student['last_name'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="phone">Phone Number</label>
    <input class="form-control" id="phone" name="phone" maxlength="30" value="<?= e($student['phone'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="course">Course / Program <span class="text-danger">*</span></label>
    <input class="form-control" id="course" name="course" maxlength="120" required placeholder="e.g. BS Information Technology" value="<?= e($student['course'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="year_level">Year Level <span class="text-danger">*</span></label>
    <select class="form-select" id="year_level" name="year_level" required>
      <option value="">Select year level</option>
      <?php foreach (['1st Year','2nd Year','3rd Year','4th Year','5th Year'] as $year): ?>
        <option value="<?= e($year) ?>" <?= (($student['year_level'] ?? '') === $year) ? 'selected' : '' ?>><?= e($year) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12">
    <label class="form-label" for="address">Address</label>
    <textarea class="form-control" id="address" name="address" rows="3"><?= e($student['address'] ?? '') ?></textarea>
  </div>
</div>
