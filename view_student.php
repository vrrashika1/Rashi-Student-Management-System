
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'View Student';
$topbarText = 'Student Details';
$activePage = 'students';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM students WHERE student_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

include __DIR__ . '/includes/header.php';
?>

<div class="panel-card p-4">

    <?php if ($student): ?>

        <h4>Student Details</h4>

        <p>
            <strong>Roll Number:</strong>
            <?= h($student['roll_number']) ?>
        </p>

        <p>
            <strong>Register Number:</strong>
            <?= h($student['register_number']) ?>
        </p>

        <p>
            <strong>Student Name:</strong>
            <?= h($student['student_name']) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= h($student['email']) ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?= h($student['phone']) ?>
        </p>

        <p>
            <strong>Admission Date:</strong>
            <?= h($student['admission_date']) ?>
        </p>

        <p>
            <strong>Gender:</strong>
            <?= h($student['gender']) ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?= h($student['department']) ?>
        </p>

        <p>
            <strong>Year:</strong>
            <?= h($student['year']) ?>
        </p>

        <p>
            <strong>Course:</strong>
            <?= h(get_course_name((int)$student['course_id'])) ?>
        </p>

        <p>
            <strong>Address:</strong>
            <?= h($student['address']) ?>
        </p>

        <a href="students.php" class="btn btn-secondary">
            Back
        </a>

        <a href="edit_student.php?id=<?= (int)$student['student_id'] ?>"
           class="btn btn-primary">
            Edit
        </a>

    <?php else: ?>

        <p>Student not found.</p>

        <a href="students.php" class="btn btn-secondary">
            Back
        </a>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
