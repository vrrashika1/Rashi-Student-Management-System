
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Edit Marks';
$topbarText = 'Update Student Marks';
$activePage = 'marks';

$message = '';
$messageType = '';

if (!isset($conn) || !$conn) {
    die('Database connection failed.');
}

// GET MARK ID
$markId = (int)($_GET['id'] ?? 0);

if ($markId <= 0) {
    die('Invalid mark ID.');
}

// UPDATE MARKS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = (int)($_POST['student_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $total_marks = (int)($_POST['total_marks'] ?? 0);
    $obtained_marks = (int)($_POST['obtained_marks'] ?? 0);
    $exam_date = $_POST['exam_date'] ?? '';

    if (
        $student_id > 0 &&
        $subject !== '' &&
        $total_marks > 0 &&
        $obtained_marks >= 0 &&
        $obtained_marks <= $total_marks &&
        $exam_date !== ''
    ) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE marks
             SET student_id = ?,
                 subject = ?,
                 total_marks = ?,
                 obtained_marks = ?,
                 exam_date = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            die('Update preparation error: ' . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "isiisi",
            $student_id,
            $subject,
            $total_marks,
            $obtained_marks,
            $exam_date,
            $markId
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header('Location: marks.php?updated=1');
            exit;
        } else {
            $message = 'Unable to update marks: ' . mysqli_stmt_error($stmt);
            $messageType = 'error';
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = 'Please enter valid details.';
        $messageType = 'error';
    }
}

// FETCH EXISTING MARK
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM marks WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $markId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$mark = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$mark) {
    die('Mark record not found.');
}

// FETCH STUDENTS
$students = mysqli_query(
    $conn,
    "SELECT student_id, student_name
     FROM students
     ORDER BY student_name ASC"
);

if (!$students) {
    die('Student query error: ' . mysqli_error($conn));
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
.edit-marks-page {
    padding: 25px;
    color: #f5f5f5;
}

.edit-marks-heading {
    color: #d4af37;
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 8px;
}

.edit-marks-subtitle {
    color: #aaa;
    margin-bottom: 25px;
}

.edit-marks-card {
    background: #171717;
    border: 1px solid #55451d;
    border-radius: 14px;
    padding: 25px;
    max-width: 850px;
}

.edit-marks-card h3 {
    color: #d4af37;
    margin-bottom: 22px;
}

.edit-marks-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.edit-marks-page label {
    display: block;
    color: #e5c45b;
    font-weight: 600;
    margin-bottom: 8px;
}

.edit-marks-page input,
.edit-marks-page select {
    width: 100%;
    padding: 12px;
    background: #242424;
    color: white;
    border: 1px solid #55451d;
    border-radius: 7px;
}

.edit-marks-page .update-btn {
    background: #d4af37;
    color: #111;
    border: none;
    padding: 12px 25px;
    border-radius: 7px;
    font-weight: 800;
    margin-top: 22px;
    cursor: pointer;
}

.edit-marks-page .cancel-btn {
    display: inline-block;
    background: #383838;
    color: white;
    padding: 12px 22px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 22px;
}

.edit-marks-page .message {
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.edit-marks-page .error {
    background: #421d1d;
    color: #ffaaaa;
}

@media (max-width: 650px) {
    .edit-marks-page {
        padding: 15px;
    }

    .edit-marks-form {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="edit-marks-page">

    <h2 class="edit-marks-heading">Edit Student Marks</h2>

    <p class="edit-marks-subtitle">
        Update the examination marks and student details.
    </p>

    <div class="edit-marks-card">

        <h3>
            <i class="bi bi-pencil-square"></i>
            Update Marks Details
        </h3>

        <?php if ($message !== ''): ?>
            <div class="message <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="edit-marks-form">

                <div>
                    <label>Student Name</label>

                    <select name="student_id" required>

                        <?php while ($student = mysqli_fetch_assoc($students)): ?>

                            <option
                                value="<?= (int)$student['student_id'] ?>"
                                <?= ((int)$student['student_id'] === (int)$mark['student_id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($student['student_name']) ?>
                            </option>

                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label>Subject</label>

                    <input
                        type="text"
                        name="subject"
                        value="<?= htmlspecialchars($mark['subject']) ?>"
                        required
                    >
                </div>

                <div>
                    <label>Total Marks</label>

                    <input
                        type="number"
                        name="total_marks"
                        value="<?= (int)$mark['total_marks'] ?>"
                        min="1"
                        required
                    >
                </div>

                <div>
                    <label>Obtained Marks</label>

                    <input
                        type="number"
                        name="obtained_marks"
                        value="<?= (int)$mark['obtained_marks'] ?>"
                        min="0"
                        required
                    >
                </div>

                <div>
                    <label>Exam Date</label>

                    <input
                        type="date"
                        name="exam_date"
                        value="<?= htmlspecialchars($mark['exam_date']) ?>"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="update-btn">
                <i class="bi bi-check-circle"></i>
                Update Marks
            </button>

            <a href="marks.php" class="cancel-btn">
                Cancel
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
