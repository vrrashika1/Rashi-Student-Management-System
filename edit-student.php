<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Edit Student';
$topbarText = 'Edit Student';
$activePage = 'edit-student';

$students = $_SESSION['students'];
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : (int)($students[0]['id'] ?? 0));

$currentStudent = null;
foreach ($students as $s) {
    if ((int)$s['id'] === $selectedId) {
        $currentStudent = $s;
        break;
    }
}

$errors = [];
$updatedStudent = null;

$formData = $currentStudent ?? [
    'id' => 0,
    'roll_number' => '',
    'register_number' => '',
    'student_name' => '',
    'email' => '',
    'phone' => '',
    'admission_date' => '',
    'gender' => '',
    'department' => '',
    'year' => '',
    'course_id' => '',
    'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentStudent !== null) {
    foreach ($formData as $key => $val) {
        if ($key === 'id') continue;
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    $errors = validate_student_post($formData, $_SESSION['students'], $selectedId);

    if (empty($errors)) {
        foreach ($_SESSION['students'] as &$s) {
            if ((int)$s['id'] === $selectedId) {
                $s['roll_number']     = $formData['roll_number'];
                $s['register_number'] = $formData['register_number'];
                $s['student_name']    = $formData['student_name'];
                $s['email']           = $formData['email'];
                $s['phone']           = $formData['phone'];
                $s['admission_date']  = $formData['admission_date'];
                $s['gender']          = $formData['gender'];
                $s['department']      = $formData['department'];
                $s['year']            = $formData['year'];
                $s['course_id']       = (int)$formData['course_id'];
                $s['address']         = $formData['address'];
                $updatedStudent = $s;
                break;
            }
        }
        unset($s);
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="panel-card p-4 p-md-5 mx-auto" style="max-width: 960px;">
  <div class="row g-3 align-items-center mb-4 pb-3 border-bottom">
    <div class="col-md-6">
      <h2 class="h5 fw-bold mb-1">Update Student Record (POST)</h2>
      <p class="small text-muted mb-0">Same uniqueness and phone prefix validation rules apply.</p>
    </div>
    <div class="col-md-6">
      <form method="GET" action="edit-student.php">
        <select class="form-select" name="id" onchange="this.form.submit()">
          <?php foreach ($_SESSION['students'] as $opt): ?>
            <option value="<?= (int)$opt['id'] ?>" <?= (int)$opt['id'] === $selectedId ? 'selected' : '' ?>>
              <?= h($opt['roll_number']) ?> / <?= h($opt['register_number']) ?> — <?= h($opt['student_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-4">
      <ul class="mb-0 small">
        <?php foreach ($errors as $err): ?>
          <li><?= h($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($updatedStudent !== null): ?>
    <div class="alert alert-success mb-4 small">
      <strong>Updated &amp; escaped with htmlspecialchars():</strong>
      <?= h($updatedStudent['student_name']) ?> · Roll <?= h($updatedStudent['roll_number']) ?> · Reg <?= h($updatedStudent['register_number']) ?> · Phone <?= h($updatedStudent['phone']) ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="edit-student.php?id=<?= $selectedId ?>" novalidate>
    <input type="hidden" name="id" value="<?= $selectedId ?>" />
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Roll Number *</label>
        <input type="text" class="form-control font-mono <?= isset($errors['roll_number']) ? 'is-invalid' : '' ?>" name="roll_number" value="<?= h((string)$formData['roll_number']) ?>" required />
      </div>
      <div class="col-md-4">
        <label class="form-label">Register Number *</label>
        <input type="text" class="form-control font-mono <?= isset($errors['register_number']) ? 'is-invalid' : '' ?>" name="register_number" value="<?= h((string)$formData['register_number']) ?>" required />
      </div>
      <div class="col-md-4">
        <label class="form-label">Admission Date *</label>
        <input type="date" class="form-control font-mono <?= isset($errors['admission_date']) ? 'is-invalid' : '' ?>" name="admission_date" value="<?= h((string)$formData['admission_date']) ?>" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Student Name *</label>
        <input type="text" class="form-control" name="student_name" value="<?= h((string)$formData['student_name']) ?>" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Email Address *</label>
        <input type="email" class="form-control" name="email" value="<?= h((string)$formData['email']) ?>" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone Number * (starts with 6–9)</label>
        <input type="tel" class="form-control font-mono <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" name="phone" maxlength="10" value="<?= h((string)$formData['phone']) ?>" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Gender *</label>
        <select class="form-select" name="gender" required>
          <?php foreach (['Female', 'Male', 'Other'] as $g): ?>
            <option value="<?= h($g) ?>" <?= $formData['gender'] === $g ? 'selected' : '' ?>><?= h($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Department *</label>
        <select class="form-select" name="department" required>
          <?php foreach (['Computer Science', 'Computer Applications', 'Commerce', 'Management', 'Electronics'] as $d): ?>
            <option value="<?= h($d) ?>" <?= $formData['department'] === $d ? 'selected' : '' ?>><?= h($d) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Year *</label>
        <select class="form-select" name="year" required>
          <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $y): ?>
            <option value="<?= h($y) ?>" <?= $formData['year'] === $y ? 'selected' : '' ?>><?= h($y) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Course *</label>
        <select class="form-select" name="course_id" required>
          <?php foreach ($_SESSION['courses'] as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (string)$formData['course_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label">Address *</label>
        <textarea class="form-control" name="address" rows="3" required><?= h((string)$formData['address']) ?></textarea>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
      <a href="students.php" class="btn btn-outline-secondary px-4">Cancel</a>
      <button type="submit" class="btn btn-primary px-4">Save Changes</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
