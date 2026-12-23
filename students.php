<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Student List';
$topbarText = 'Student Directory';
$activePage = 'students';

$message = '';

// Handle POST Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $_SESSION['students'] = array_values(array_filter(
        $_SESSION['students'],
        fn($s) => (int)$s['id'] !== $deleteId
    ));
    $message = 'Student record removed from session.';
}

$search     = trim($_GET['search'] ?? '');
$deptFilter = trim($_GET['department'] ?? 'All');
$yearFilter = trim($_GET['year'] ?? 'All');

$filteredStudents = array_filter($_SESSION['students'], function ($s) use ($search, $deptFilter, $yearFilter) {
    if ($deptFilter !== 'All' && $s['department'] !== $deptFilter) return false;
    if ($yearFilter !== 'All' && $s['year'] !== $yearFilter) return false;
    if ($search !== '') {
        $needle = strtolower($search);
        $haystack = strtolower(
            $s['roll_number'] . ' ' .
            $s['register_number'] . ' ' .
            $s['student_name'] . ' ' .
            $s['email'] . ' ' .
            $s['phone'] . ' ' .
            get_course_name((int)$s['course_id'])
        );
        if (strpos($haystack, $needle) === false) return false;
    }
    return true;
});

include __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= h($message) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="panel-card overflow-hidden">
  <form method="GET" action="students.php" class="p-4 border-bottom">
    <div class="row g-3 align-items-center">
      <div class="col-md-5">
        <input type="text" class="form-control" name="search" value="<?= h($search) ?>" placeholder="Search by roll no., register no., name, email, phone..." />
      </div>
      <div class="col-6 col-md-3">
        <select class="form-select" name="department" onchange="this.form.submit()">
          <option value="All">All Departments</option>
          <?php foreach (['Computer Science', 'Computer Applications', 'Commerce', 'Management', 'Electronics'] as $dept): ?>
            <option value="<?= h($dept) ?>" <?= $deptFilter === $dept ? 'selected' : '' ?>><?= h($dept) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select class="form-select" name="year" onchange="this.form.submit()">
          <option value="All">All Years</option>
          <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $yr): ?>
            <option value="<?= h($yr) ?>" <?= $yearFilter === $yr ? 'selected' : '' ?>><?= h($yr) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 text-md-end small text-muted font-mono">
        <?= count($filteredStudents) ?> student(s)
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
            <td colspan="8" class="text-center py-5 text-muted">No matching students found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($filteredStudents as $student): ?>
            <tr>
              <td class="font-mono fw-semibold"><?= h($student['roll_number']) ?></td>
              <td class="font-mono"><?= h($student['register_number']) ?></td>
              <td class="fw-semibold"><?= h($student['student_name']) ?></td>
              <td><?= h($student['email']) ?></td>
              <td class="font-mono"><?= h($student['phone']) ?></td>
              <td class="font-mono"><?= h($student['admission_date']) ?></td>
              <td><?= h(get_course_name((int)$student['course_id'])) ?></td>
              <td class="text-end text-nowrap">
                <a href="edit-student.php?id=<?= (int)$student['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="students.php" class="d-inline" onsubmit="return confirm('Remove this student record?');">
                  <input type="hidden" name="delete_id" value="<?= (int)$student['id'] ?>" />
                  <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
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
