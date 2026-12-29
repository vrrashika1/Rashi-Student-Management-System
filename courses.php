<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Courses';
$topbarText = 'Course Management';
$activePage = 'courses';

$message = '';
$error = '';

// Add Course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {

    $name = trim($_POST['course_name'] ?? '');
    $code = strtoupper(trim($_POST['course_code'] ?? ''));
    $dept = trim($_POST['department'] ?? '');
    $dur  = trim($_POST['duration'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '' || $code === '' || $dept === '' || $dur === '') {
        $error = 'Please fill all required fields.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO courses (name, code, department, duration, description)
             VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sssss", $name, $code, $dept, $dur, $desc);

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Course added successfully!';
        } else {
            $error = 'Unable to add course.';
        }

        mysqli_stmt_close($stmt);
    }
}

// Delete Course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {

    $deleteId = (int)($_POST['course_id'] ?? 0);

    $stmt = mysqli_prepare($conn, "DELETE FROM courses WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $deleteId);

    if (mysqli_stmt_execute($stmt)) {
        $message = 'Course deleted successfully!';
    } else {
        $error = 'Unable to delete course.';
    }

    mysqli_stmt_close($stmt);
}

// Fetch Courses
$courses = [];
$result = mysqli_query($conn, "SELECT * FROM courses ORDER BY id DESC");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
}

include __DIR__ . '/includes/header.php';
?>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<?php if ($message !== ''): ?>
    <div class="alert alert-success"><?= h($message) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel-card overflow-hidden">
            <div class="px-4 py-3 border-bottom">
                <h2 class="h6 fw-bold mb-0">Academic Programs</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Duration</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?= h($course['code']) ?></td>
                                <td><?= h($course['name']) ?></td>
                                <td><?= h($course['department']) ?></td>
                                <td><?= h($course['duration']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="courses.php"
                                          onsubmit="return confirm('Delete this course?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="course_id"
                                               value="<?= (int)$course['id'] ?>">
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (count($courses) === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center">No courses found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card p-4">
            <h2 class="h6 fw-bold mb-3">Add Course</h2>

            <form method="POST" action="courses.php">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Course Name *</label>
                    <input type="text" class="form-control"
                           name="course_name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course Code *</label>
                    <input type="text" class="form-control"
                           name="course_code" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Department *</label>
                    <select class="form-select" name="department" required>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Computer Applications">Computer Applications</option>
                        <option value="Commerce">Commerce</option>
                        <option value="Management">Management</option>
                        <option value="Electronics">Electronics</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration *</label>
                    <select class="form-select" name="duration" required>
                        <option value="2 Years">2 Years</option>
                        <option value="3 Years" selected>3 Years</option>
                        <option value="4 Years">4 Years</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control"
                              name="description" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Save Course
                </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
