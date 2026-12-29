
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Edit Student';
$topbarText = 'Edit Student Details';
$activePage = 'students';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$message = '';

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $roll_number = trim($_POST['roll_number']);
    $register_no = trim($_POST['register_no']);
    $student_name = trim($_POST['student_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $admission_date = trim($_POST['admission_date']);
    $course_id = (int)$_POST['course_id'];

    $update = mysqli_prepare($conn,
        "UPDATE students SET roll_number=?, register_no=?,
        student_name=?, email=?, phone=?, admission_date=?,
        course_id=? WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $update,
        "ssssssii",
        $roll_number,
        $register_no,
        $student_name,
        $email,
        $phone,
        $admission_date,
        $course_id,
        $id
    );

    if (mysqli_stmt_execute($update)) {
        header("Location: students.php");
        exit;
    } else {
        $message = "Unable to update student.";
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="panel-card p-4">

<h4>Edit Student</h4>

<?php if ($message !== ''): ?>
<div class="alert alert-danger"><?= h($message) ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>Roll Number</label>
<input type="text" name="roll_number" class="form-control"
value="<?= h($student['roll_number']) ?>" required>
</div>

<div class="mb-3">
<label>Register Number</label>
<input type="text" name="register_no" class="form-control"
value="<?= h($student['register_no']) ?>" required>
</div>

<div class="mb-3">
<label>Student Name</label>
<input type="text" name="student_name" class="form-control"
value="<?= h($student['student_name']) ?>" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?= h($student['email']) ?>" required>
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?= h($student['phone']) ?>" required>
</div>

<div class="mb-3">
<label>Admission Date</label>
<input type="date" name="admission_date" class="form-control"
value="<?= h($student['admission_date']) ?>" required>
</div>

<div class="mb-3">
<label>Course ID</label>
<input type="number" name="course_id" class="form-control"
value="<?= (int)$student['course_id'] ?>" required>
</div>

<button type="submit" class="btn btn-primary">Update Student</button>

<a href="students.php" class="btn btn-secondary">Cancel</a>

</form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
