<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Dashboard';
$topbarText = 'Dashboard';
$activePage = 'dashboard';

$students = $_SESSION['students'];
$courses  = $_SESSION['courses'];

$totalStudents = count($students);
$totalCourses  = count($courses);
$totalAdmins   = 1;

$recentStudents = array_slice(array_reverse($students), 0, 5);

$deptCounts = [];
foreach ($students as $s) {
    $d = $s['department'];
    $deptCounts[$d] = ($deptCounts[$d] ?? 0) + 1;
}

include __DIR__ . '/includes/header.php';
?>

<section class="welcome-banner mb-4">
  <div class="row align-items-center g-3">
    <div class="col-lg-8">
      <h1>Welcome to Rashi Student Management System</h1>
      <p>Oversee student registrations, department enrollment, and academic courses from one responsive PHP portal (no database required).</p>
    </div>
    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
      <a href="add_student.php" class="btn btn-light text-primary fw-semibold">
        <i class="bi bi-person-plus me-1"></i> Add Student
      </a>
      <a href="student.php" class="btn btn-outline-light fw-medium">View Directory</a>
    </div>
  </div>
</section>

<section class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="stat-card">
      <div>
        <div class="stat-label">Total Students</div>
        <div class="stat-value font-mono"><?= h((string)$totalStudents) ?></div>
        <div class="stat-meta">Active enrollments across all years</div>
      </div>
      <div class="stat-icon blue"><i class="bi bi-people"></i></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card">
      <div>
        <div class="stat-label">Total Courses</div>
        <div class="stat-value font-mono"><?= h((string)$totalCourses) ?></div>
        <div class="stat-meta">Undergraduate and postgraduate programs</div>
      </div>
      <div class="stat-icon indigo"><i class="bi bi-journal-bookmark"></i></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card">
      <div>
        <div class="stat-label">Total Admins</div>
        <div class="stat-value font-mono"><?= h((string)$totalAdmins) ?></div>
        <div class="stat-meta">Authorized registrar account</div>
      </div>
      <div class="stat-icon emerald"><i class="bi bi-shield-check"></i></div>
    </div>
  </div>
</section>

<section class="row g-4">
  <div class="col-xl-8">
    <div class="panel-card overflow-hidden">
      <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
        <div>
          <h2 class="h6 fw-bold mb-0">Recent Students</h2>
          <div class="small text-muted">Latest records added to the session registry</div>
        </div>
        <a href="students.php" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-modern">
          <thead>
            <tr>
              <th>Roll No.</th>
              <th>Register No.</th>
              <th>Student Name</th>
              <th>Department</th>
              <th>Phone</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentStudents as $student): ?>
              <tr>
                <td class="font-mono fw-medium"><?= h($student['roll_number']) ?></td>
                <td class="font-mono"><?= h($student['register_number']) ?></td>
                <td class="fw-semibold"><?= h($student['student_name']) ?></td>
                <td><?= h($student['department']) ?></td>
                <td class="font-mono"><?= h($student['phone']) ?></td>
                <td class="text-end">
                  <a href="edit-student.php?id=<?= (int)$student['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-xl-4 d-flex flex-column gap-4">
    <div class="panel-card p-4">
      <h2 class="h6 fw-bold mb-1">Quick Actions</h2>
      <p class="small text-muted mb-3">Common administrative workflows</p>
      <div class="d-grid gap-2">
        <a href="add-student.php" class="btn btn-primary text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-person-plus me-2"></i>Register New Student</span>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a href="courses.php" class="btn btn-outline-secondary text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-journal-plus me-2"></i>Manage Courses</span>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a href="profile.php#database-plan" class="btn btn-outline-secondary text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-database me-2"></i>Database Table Plan</span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="panel-card p-4">
      <h2 class="h6 fw-bold mb-1">Department Enrollment</h2>
      <p class="small text-muted mb-3">Student share by academic department</p>
      <?php foreach ($deptCounts as $dept => $count): ?>
        <?php $pct = $totalStudents > 0 ? round(($count / $totalStudents) * 100) : 0; ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span><?= h($dept) ?></span>
            <span class="font-mono text-muted"><?= h((string)$count) ?> (<?= $pct ?>%)</span>
          </div>
          <div class="progress" style="height:6px;">
            <div class="progress-bar bg-primary" style="width: <?= $pct ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
