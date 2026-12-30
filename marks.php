
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Marks Entry';
$topbarText = 'Student Marks Entry';
$activePage = 'marks';

$message = '';
$messageType = '';

if (!isset($conn) || !$conn) {
    die('Database connection failed.');
}

// DELETE MARK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $deleteId = (int)$_POST['delete_id'];

    if ($deleteId > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM marks WHERE id = ?");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $deleteId);

            if (mysqli_stmt_execute($stmt)) {
                $message = 'Marks deleted successfully!';
                $messageType = 'success';
            } else {
                $message = 'Unable to delete marks.';
                $messageType = 'error';
            }

            mysqli_stmt_close($stmt);
        }
    }
}

// SAVE MARKS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_marks'])) {

    $student_id = (int)($_POST['student_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $total_marks = (int)($_POST['total_marks'] ?? 100);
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
            "INSERT INTO marks
            (student_id, subject, total_marks, obtained_marks, exam_date)
            VALUES (?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "isiis",
                $student_id,
                $subject,
                $total_marks,
                $obtained_marks,
                $exam_date
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = 'Marks added successfully!';
                $messageType = 'success';
            } else {
                $message = 'Unable to save marks: ' . mysqli_stmt_error($stmt);
                $messageType = 'error';
            }

            mysqli_stmt_close($stmt);
        }
    } else {
        $message = 'Please enter valid details.';
        $messageType = 'error';
    }
}

// FETCH STUDENTS
$students = mysqli_query(
    $conn,
    "SELECT student_id, student_name FROM students ORDER BY student_name ASC"
);

if (!$students) {
    die('Student query error: ' . mysqli_error($conn));
}

// FETCH MARKS
$marks = mysqli_query(
    $conn,
    "SELECT m.id, m.subject, m.total_marks,
            m.obtained_marks, m.exam_date, s.student_name
     FROM marks m
     INNER JOIN students s ON m.student_id = s.student_id
     ORDER BY m.id DESC"
);

if (!$marks) {
    die('Marks query error: ' . mysqli_error($conn));
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
.marks-page {
    padding: 25px;
    color: #f5f5f5;
}

.marks-heading {
    color: #d4af37;
    font-size: 27px;
    font-weight: 800;
}

.marks-subtitle {
    color: #aaa;
    margin-bottom: 25px;
}

.marks-card {
    background: #171717;
    border: 1px solid #55451d;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 25px;
}

.marks-card h3 {
    color: #d4af37;
    margin-bottom: 22px;
}

.marks-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.marks-page label {
    display: block;
    color: #e5c45b;
    font-weight: 600;
    margin-bottom: 8px;
}

.marks-page input,
.marks-page select {
    width: 100%;
    padding: 12px;
    background: #242424;
    color: white;
    border: 1px solid #55451d;
    border-radius: 7px;
}

.marks-page .save-btn {
    background: #d4af37;
    color: #111;
    border: none;
    padding: 12px 25px;
    border-radius: 7px;
    font-weight: 800;
    margin-top: 22px;
    cursor: pointer;
}

.marks-page .message {
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.marks-page .success {
    background: #19351f;
    color: #a7e8b2;
}

.marks-page .error {
    background: #421d1d;
    color: #ffaaaa;
}

.marks-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.marks-page table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

.marks-page th {
    background: #302613;
    color: #e5c45b;
    padding: 14px;
    text-align: left;
}

.marks-page td {
    background: #1c1c1c;
    color: white;
    padding: 13px;
    border-bottom: 1px solid #383838;
}

.marks-page .edit-btn {
    background: #d4af37;
    color: #111;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 700;
}

.marks-page .delete-btn {
    background: #b83232;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

@media (max-width: 650px) {
    .marks-page {
        padding: 15px;
    }

    .marks-form {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="marks-page">

    <h2 class="marks-heading">Student Marks Entry</h2>

    <p class="marks-subtitle">
        Manage and record student examination marks.
    </p>

    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="marks-card">

        <h3>
            <i class="bi bi-award"></i>
            Enter Student Marks
        </h3>

        <form method="POST">

            <div class="marks-form">

                <div>
                    <label>Student Name</label>
                    <select name="student_id" required>
                        <option value="">Select Student</option>

                        <?php while ($student = mysqli_fetch_assoc($students)): ?>
                            <option value="<?= (int)$student['student_id'] ?>">
                                <?= htmlspecialchars($student['student_name']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label>Subject</label>
                    <input type="text" name="subject" required>
                </div>

                <div>
                    <label>Total Marks</label>
                    <input type="number" name="total_marks"
                           value="100" min="1" required>
                </div>

                <div>
                    <label>Obtained Marks</label>
                    <input type="number" name="obtained_marks"
                           min="0" required>
                </div>

                <div>
                    <label>Exam Date</label>
                    <input type="date" name="exam_date" required>
                </div>

            </div>

            <button type="submit" name="save_marks" class="save-btn">
                <i class="bi bi-check-circle"></i>
                Save Marks
            </button>

        </form>

    </div>

    <div class="marks-card">

        <h3>
            <i class="bi bi-table"></i>
            Student Marks List
        </h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Total Marks</th>
                        <th>Obtained Marks</th>
                        <th>Exam Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($marks) > 0): ?>

                        <?php while ($mark = mysqli_fetch_assoc($marks)): ?>

                            <tr>
                                <td><?= htmlspecialchars($mark['student_name']) ?></td>

                                <td><?= htmlspecialchars($mark['subject']) ?></td>

                                <td><?= (int)$mark['total_marks'] ?></td>

                                <td><?= (int)$mark['obtained_marks'] ?></td>

                                <td><?= htmlspecialchars($mark['exam_date']) ?></td>

                                <td>
                                    <a href="edit-mark.php?id=<?= (int)$mark['id'] ?>"
                                       class="edit-btn">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this mark?');">

                                        <input type="hidden"
                                               name="delete_id"
                                               value="<?= (int)$mark['id'] ?>">

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">No marks records found.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
