<<<<<<< HEAD
<?php
require_once 'db.php';
require_once 'functions.php';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM students";
$params = [];

if ($q !== '') {
    $sql .= " WHERE student_number LIKE :q OR first_name LIKE :q OR last_name LIKE :q
              OR email LIKE :q OR course LIKE :q";
    $params['q'] = '%' . $q . '%';
}
$sql .= " ORDER BY created_at DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
$flash = flash_message();
$pageTitle = 'Students';
require 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="h2 mb-1">Student Records</h1>
    <p class="text-secondary mb-0">Create, view, update, and delete student information.</p>
  </div>
  <a href="create.php" class="btn btn-primary">+ Add Student</a>
</div>

<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<form class="row g-2 mb-3" method="get" action="index.php">
  <div class="col-sm-9 col-md-10">
    <label for="q" class="visually-hidden">Search students</label>
    <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>"
      placeholder="Search by student number, name, email, or course">
  </div>
  <div class="col-sm-3 col-md-2 d-grid">
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </div>
  <?php if ($q !== ''): ?><div class="col-12"><a href="index.php" class="small">Clear search</a></div><?php endif; ?>
</form>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Student No.</th><th>Full Name</th><th>Email</th><th>Course</th><th>Year</th><th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$students): ?>
        <tr><td colspan="6" class="text-center text-secondary py-4">No student records found.</td></tr>
      <?php else: foreach ($students as $student): ?>
        <tr>
          <td><?= e($student['student_number']) ?></td>
          <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
          <td><?= e($student['email']) ?></td>
          <td><?= e($student['course']) ?></td>
          <td><?= e($student['year_level']) ?></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="read.php?id=<?= (int)$student['id'] ?>">View</a>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$student['id'] ?>">Edit</a>
            <form class="d-inline" method="post" action="delete.php" onsubmit="return confirmDelete();">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<p class="text-secondary small mt-2">Records found: <?= count($students) ?></p>
<?php require 'footer.php'; ?>
=======
<?php

require_once "db.php";

// Escape output to prevent HTML injection.
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

// Get search input.
$search = trim($_GET["search"] ?? "");

// Retrieve all students or search for matching records.
if ($search !== "") {

    $sql = "SELECT * FROM students
            WHERE student_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
            OR course LIKE ?
            ORDER BY student_id DESC";

    $stmt = $pdo->prepare($sql);

    $keyword = "%" . $search . "%";

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $sql = "SELECT * FROM students
            ORDER BY student_id DESC";

    $stmt = $pdo->query($sql);
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Student Management System</h2>

        <a href="create.php" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    <?php if (isset($_GET["message"])): ?>

        <div class="alert alert-success">
            <?php

            $messages = [
                "added" => "Student successfully added.",
                "updated" => "Student successfully updated.",
                "deleted" => "Student successfully deleted."
            ];

            echo e(
                $messages[$_GET["message"]]
                ?? "Operation completed."
            );

            ?>
        </div>

    <?php endif; ?>

    <div class="card shadow">

        <div class="card-body">

            <!-- Search Form -->
            <form method="GET" class="mb-3">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by student number, first name, last name, or course..."
                        value="<?= e($search) ?>"
                    >

                    <button type="submit" class="btn btn-dark">
                        Search
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

            <!-- Student Records Table -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Student Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td><?= (int)$student["student_id"] ?></td>

                                <td><?= e($student["student_number"]) ?></td>

                                <td>
                                    <?= e($student["first_name"]) ?>
                                    <?= e($student["last_name"]) ?>
                                </td>

                                <td><?= e($student["email"]) ?></td>

                                <td><?= e($student["course"]) ?></td>

                                <td><?= e($student["year_level"]) ?></td>

                                <td class="text-nowrap">

                                    <a
                                        href="edit.php?id=<?= (int)$student["student_id"] ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this student?');">

                                        <input
                                            type="hidden"
                                            name="student_id"
                                            value="<?= (int)$student["student_id"] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No student records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total records: <?= count($students) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>

<?php

require_once "db.php";

// Escape output to prevent HTML injection.
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

// Get search input.
$search = trim($_GET["search"] ?? "");

// Retrieve all students or search for matching records.
if ($search !== "") {

    $sql = "SELECT * FROM students
            WHERE student_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
            OR course LIKE ?
            ORDER BY student_id DESC";

    $stmt = $pdo->prepare($sql);

    $keyword = "%" . $search . "%";

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $sql = "SELECT * FROM students
            ORDER BY student_id DESC";

    $stmt = $pdo->query($sql);
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Student Management System</h2>

        <a href="create.php" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    <?php if (isset($_GET["message"])): ?>

        <div class="alert alert-success">
            <?php

            $messages = [
                "added" => "Student successfully added.",
                "updated" => "Student successfully updated.",
                "deleted" => "Student successfully deleted."
            ];

            echo e(
                $messages[$_GET["message"]]
                ?? "Operation completed."
            );

            ?>
        </div>

    <?php endif; ?>

    <div class="card shadow">

        <div class="card-body">

            <!-- Search Form -->
            <form method="GET" class="mb-3">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by student number, first name, last name, or course..."
                        value="<?= e($search) ?>"
                    >

                    <button type="submit" class="btn btn-dark">
                        Search
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

            <!-- Student Records Table -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Student Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td><?= (int)$student["student_id"] ?></td>

                                <td><?= e($student["student_number"]) ?></td>

                                <td>
                                    <?= e($student["first_name"]) ?>
                                    <?= e($student["last_name"]) ?>
                                </td>

                                <td><?= e($student["email"]) ?></td>

                                <td><?= e($student["course"]) ?></td>

                                <td><?= e($student["year_level"]) ?></td>

                                <td class="text-nowrap">

                                    <a
                                        href="edit.php?id=<?= (int)$student["student_id"] ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this student?');">

                                        <input
                                            type="hidden"
                                            name="student_id"
                                            value="<?= (int)$student["student_id"] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No student records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total records: <?= count($students) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>
>>>>>>> 8ad1794956f15653542d2c6cd8766b04011f7217
