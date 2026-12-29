
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Student List';
$topbarText = 'Student Directory';
$activePage = 'students';

$message = '';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $deleteId = (int) $_POST['delete_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM students WHERE student_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $deleteId);

    if (mysqli_stmt_execute($stmt)) {
        $message = 'Student record deleted successfully!';
    } else {
        $message = 'Unable to delete student record.';
    }

    mysqli_stmt_close($stmt);
}

// Search and filters
$search     = trim($_GET['search'] ?? '');
$deptFilter = trim($_GET['department'] ?? 'All');
$yearFilter = trim($_GET['year'] ?? 'All');

// Build query
$sql = "SELECT * FROM students WHERE 1=1";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " AND (
        roll_number LIKE ?
        OR register_number LIKE ?
        OR student_name LIKE ?
        OR email LIKE ?
        OR phone LIKE ?
    )";

    $searchValue = '%' . $search . '%';

    for ($i = 0; $i < 5; $i++) {
        $params[] = $searchValue;
        $types .= 's';
    }
}

if ($deptFilter !== 'All') {
    $sql .= " AND department = ?";
    $params[] = $deptFilter;
    $types .= 's';
}

if ($yearFilter !== 'All') {
    $sql .= " AND year = ?";
    $params[] = $yearFilter;
    $types .= 's';
}

$sql .= " ORDER BY student_id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$filteredStudents = [];

while ($row = mysqli_fetch_assoc($result)) {
    $filteredStudents[] = $row;
}

mysqli_stmt_close($stmt);

include __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= h($message) ?>
    <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="panel-card overflow-hidden">

    <form method="GET" action="students.php" class="p-4 border-bottom">

        <div class="row g-3 align-items-center">

            <div class="col-md-5">
                <input type="text"
                       class="form-control"
                       name="search"
                       value="<?= h($search) ?>"
                       placeholder="Search by roll no., register no., name, email, phone...">
            </div>

            <div class="col-6 col-md-3">
                <select class="form-select"
                        name="department"
                        onchange="this.form.submit()">

                    <option value="All">All Departments</option>

                    <?php foreach ([
                        'Computer Science',
                        'Computer Applications',
                        'Commerce',
                        'Management',
                        'Electronics'
                    ] as $dept): ?>

                    <option value="<?= h($dept) ?>"
                        <?= $deptFilter === $dept ? 'selected' : '' ?>>
                        <?= h($dept) ?>
                    </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-6 col-md-2">
                <select class="form-select"
                        name="year"
                        onchange="this.form.submit()">

                    <option value="All">All Years</option>

                    <?php foreach ([
                        '1st Year',
                        '2nd Year',
                        '3rd Year',
                        '4th Year'
                    ] as $yr): ?>

                    <option value="<?= h($yr) ?>"
                        <?= $yearFilter === $yr ? 'selected' : '' ?>>
                        <?= h($yr) ?>
                    </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-2 text-md-end small text-muted font-mono">
                <?= count($filteredStudents) ?> student(s)
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm">
                    Search
                </button>

                <a href="students.php" class="btn btn-secondary btn-sm">
                    Clear
                </a>
            </div>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-modern">

            <thead>
                <tr>
                    <th>Roll No.</th>
                    <th>Register No.</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Admission Date</th>
                    <th>Course</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($filteredStudents)): ?>

                <tr>
                    <td colspan="8"
                        class="text-center py-5 text-muted">
                        No matching students found.
                    </td>
                </tr>

                <?php else: ?>

                <?php foreach ($filteredStudents as $student): ?>

                <tr>

                    <td class="font-mono fw-semibold">
                        <?= h($student['roll_number']) ?>
                    </td>

                    <td class="font-mono">
                        <?= h($student['register_number']) ?>
                    </td>

                    <td class="fw-semibold">
                        <?= h($student['student_name']) ?>
                    </td>

                    <td>
                        <?= h($student['email']) ?>
                    </td>

                    <td class="font-mono">
                        <?= h($student['phone']) ?>
                    </td>

                    <td class="font-mono">
                        <?= h($student['admission_date']) ?>
                    </td>

                    <td>
                        <?= h(get_course_name((int)$student['course_id'])) ?>
                    </td>

                    <td class="text-end text-nowrap">

                        <a href="view_student.php?id=<?= (int)$student['student_id'] ?>"
                           class="btn btn-sm btn-outline-info">
                            View
                        </a>

                        <a href="edit_student.php?id=<?= (int)$student['student_id'] ?>"
                           class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>

                        <form method="POST"
                              action="students.php"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?');">

                            <input type="hidden"
                                   name="delete_id"
                                   value="<?= (int)$student['student_id'] ?>">

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
