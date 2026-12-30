<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM students
        WHERE roll_number LIKE ?
        OR register_no LIKE ?
        OR student_name LIKE ?
        OR email LIKE ?
        OR phone LIKE ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

$keyword = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $keyword,
    $keyword,
    $keyword,
    $keyword,
    $keyword
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while ($student = mysqli_fetch_assoc($result)):
?>
<tr>
    <td><?= h($student['roll_number']) ?></td>
    <td><?= h($student['register_no']) ?></td>
    <td><?= h($student['student_name']) ?></td>
    <td><?= h($student['email']) ?></td>
    <td><?= h($student['phone']) ?></td>
    <td><?= h($student['admission_date']) ?></td>
    <td><?= h(get_course_name((int)$student['course_id'])) ?></td>
    <td class="text-end text-nowrap">
        <a href="../view_student.php?id=<?= (int)$student['id'] ?>"
           class="btn btn-sm btn-outline-info">View</a>

        <a href="../edit-student.php?id=<?= (int)$student['id'] ?>"
           class="btn btn-sm btn-outline-primary">Edit</a>
    </td>
</tr>
<?php endwhile; ?>

<?php
mysqli_stmt_close($stmt);
?>
