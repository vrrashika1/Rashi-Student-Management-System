<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Add Student';
$topbarText = 'Add New Student';
$activePage = 'add-student';

$errors = [];
$photoName = '';
$photoExtension = '';
$submittedStudent = null;

$formData = [
    'roll_number'     => '',
    'register_number' => '',
    'student_name'    => '',
    'email'           => '',
    'phone'           => '',
    'admission_date'  => date('Y-m-d'),
    'gender'          => '',
    'department'      => '',
    'year'            => '',
    'course_id'       => '',
    'address'         => '',
];

// Handle POST submission with PHP validation (no database)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $defaultVal) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    // Validate all fields, uniqueness of Roll & Register No., phone starting with 6-9, and date
    $errors = validate_student_post($formData, $_SESSION['students']);
    // Student photo validation
if (isset($_FILES['student_photo']) && $_FILES['student_photo']['error'] !== UPLOAD_ERR_NO_FILE) {

    $photo = $_FILES['student_photo'];

    if ($photo['error'] !== UPLOAD_ERR_OK) {
        $errors['student_photo'] = 'Photo upload failed.';
    } elseif ($photo['size'] > 2 * 1024 * 1024) {
        $errors['student_photo'] = 'Photo must be under 2 MB.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($photo['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png'
        ];

        if (!isset($allowedTypes[$mime])) {
            $errors['student_photo'] = 'Only JPG and PNG files are allowed.';
        } else {
            $photoExtension = $allowedTypes[$mime];
        }
    }
}

    if (empty($errors)) {
      if (
    isset($_FILES['student_photo']) &&
    $_FILES['student_photo']['error'] === UPLOAD_ERR_OK
) {
    $photoName = bin2hex(random_bytes(16)) . '.' . $photoExtension;

    $uploadDir = __DIR__ . '/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!move_uploaded_file(
        $_FILES['student_photo']['tmp_name'],
        $uploadDir . $photoName
    )) {
        $errors['student_photo'] = 'Unable to save uploaded photo.';
    }
}
        if (empty($errors)) {
          $nextId = 1;
        foreach ($_SESSION['students'] as $s) {
            if ((int)$s['id'] >= $nextId) {
                $nextId = (int)$s['id'] + 1;
            }
        }

        
        
$courseName = get_course_name((int)$formData['course_id']);
$courseId = (int)$formData['course_id'];

$sql = "INSERT INTO students
(roll_number, register_no, student_name, email, phone, course, year, admission_date, gender, department, course_id, address, photo)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssssssiss",
    $formData['roll_number'],
    $formData['register_number'],
    $formData['student_name'],
    $formData['email'],
    $formData['phone'],
    $courseName,
    $formData['year'],
    $formData['admission_date'],
    $formData['gender'],
    $formData['department'],
    $courseId,
    $formData['address'],
    $photoName
);

if (!mysqli_stmt_execute($stmt)) {
    $errors['database'] = 'Database Error: ' . mysqli_stmt_error($stmt);
}

if (empty($errors)) {
    $submittedStudent = $formData;
}

mysqli_stmt_close($stmt);

        // Clear form for next entry
        if ($submittedStudent !== null) {
        $formData = [
            'roll_number'     => '',
            'register_number' => '',
            'student_name'    => '',
            'email'           => '',
            'phone'           => '',
            'admission_date'  => date('Y-m-d'),
            'gender'          => '',
            'department'      => '',
            'year'            => '',
            'course_id'       => '',
            'address'         => '',
        ];
    }
}
}
}

include __DIR__ . '/includes/header.php';
?>

<div class="panel-card p-4 p-md-5 mx-auto" style="max-width: 960px;">
  <div class="mb-4 pb-3 border-bottom">
    <h2 class="h5 fw-bold mb-1">Student Registration Form (POST)</h2>
    <p class="small text-muted mb-0">
      Roll Number &amp; Register Number must be unique. Phone Number must be 10 digits starting with 6, 7, 8, or 9 (1–5 invalid).
    </p>
  </div>

  <?php if ($submittedStudent !== null): ?>
    <div class="alert alert-success">
        Student added successfully!
    </div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-4" role="alert">
      <div class="fw-bold mb-2">
        <i class="bi bi-exclamation-triangle me-1"></i> Validation failed — please correct the following:
      </div>
      <ul class="mb-0 small">
        <?php foreach ($errors as $errorMsg): ?>
          <li><?= h($errorMsg) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($submittedStudent !== null): ?>
    <div class="alert alert-success mb-4" role="alert">
      <h3 class="h6 fw-bold mb-2">
        <i class="bi bi-check2-circle me-1"></i> Student Registered — Submitted Data (Escaped with htmlspecialchars())
      </h3>
      <div class="row g-2 small">
        <div class="col-md-4"><strong>Roll Number:</strong> <span class="font-mono"><?= h($submittedStudent['roll_number']) ?></span></div>
        <div class="col-md-4"><strong>Register Number:</strong> <span class="font-mono"><?= h($submittedStudent['register_number']) ?></span></div>
        <div class="col-md-4"><strong>Admission Date:</strong> <span class="font-mono"><?= h($submittedStudent['admission_date']) ?></span></div>
        <div class="col-md-4"><strong>Student Name:</strong> <?= h($submittedStudent['student_name']) ?></div>
        <div class="col-md-4"><strong>Email:</strong> <?= h($submittedStudent['email']) ?></div>
        <div class="col-md-4"><strong>Phone:</strong> <span class="font-mono"><?= h($submittedStudent['phone']) ?></span></div>
        <div class="col-md-4"><strong>Gender:</strong> <?= h($submittedStudent['gender']) ?></div>
        <div class="col-md-4"><strong>Department:</strong> <?= h($submittedStudent['department']) ?></div>
        <div class="col-md-4"><strong>Year:</strong> <?= h($submittedStudent['year']) ?></div>
        <div class="col-md-6"><strong>Course:</strong> <?= h(get_course_name((int)$submittedStudent['course_id'])) ?></div>
        <div class="col-md-6"><strong>Address:</strong> <?= h($submittedStudent['address']) ?></div>
      </div>
      <div class="mt-3">
        <a href="student.php" class="btn btn-sm btn-success">View in Student List</a>
      </div>
    </div>
  <?php endif; ?>

  <form method="POST" action="add-student.php" enctype="multipart/form-data" novalidate>
    <div class="row g-3">
      <div class="col-md-4">
        <label for="roll_number" class="form-label">Roll Number * <span class="text-muted small">(Unique)</span></label>
        <input
          type="text"
          class="form-control font-mono <?= isset($errors['roll_number']) ? 'is-invalid' : '' ?>"
          id="roll_number"
          name="roll_number"
          value="<?= h($formData['roll_number']) ?>"
          placeholder="e.g. CS-102"
          required
        />
        <?php if (isset($errors['roll_number'])): ?>
          <div class="invalid-feedback"><?= h($errors['roll_number']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <label for="register_number" class="form-label">Register Number * <span class="text-muted small">(Unique)</span></label>
        <input
          type="text"
          class="form-control font-mono <?= isset($errors['register_number']) ? 'is-invalid' : '' ?>"
          id="register_number"
          name="register_number"
          value="<?= h($formData['register_number']) ?>"
          placeholder="e.g. 25CS012"
          required
        />
        <?php if (isset($errors['register_number'])): ?>
          <div class="invalid-feedback"><?= h($errors['register_number']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <label for="admission_date" class="form-label">Admission Date *</label>
        <input
          type="date"
          class="form-control font-mono <?= isset($errors['admission_date']) ? 'is-invalid' : '' ?>"
          id="admission_date"
          name="admission_date"
          value="<?= h($formData['admission_date']) ?>"
          required
        />
        <?php if (isset($errors['admission_date'])): ?>
          <div class="invalid-feedback"><?= h($errors['admission_date']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-6">
        <label for="student_name" class="form-label">Student Name *</label>
        <input
          type="text"
          class="form-control <?= isset($errors['student_name']) ? 'is-invalid' : '' ?>"
          id="student_name"
          name="student_name"
          value="<?= h($formData['student_name']) ?>"
          placeholder="Full legal name"
          required
        />
        <?php if (isset($errors['student_name'])): ?>
          <div class="invalid-feedback"><?= h($errors['student_name']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-6">
        <label for="email" class="form-label">Email Address *</label>
        <input
          type="email"
          class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
          id="email"
          name="email"
          value="<?= h($formData['email']) ?>"
          placeholder="student@rashi.edu"
          required
        />
        <?php if (isset($errors['email'])): ?>
          <div class="invalid-feedback"><?= h($errors['email']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-6">
        <label for="phone" class="form-label">Phone Number * <span class="text-muted small">(Must start with 6, 7, 8, or 9)</span></label>
        <input
          type="tel"
          class="form-control font-mono <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
          id="phone"
          name="phone"
          value="<?= h($formData['phone']) ?>"
          placeholder="e.g. 9840123456"
          maxlength="10"
          required
        />
        <?php if (isset($errors['phone'])): ?>
          <div class="invalid-feedback"><?= h($errors['phone']) ?></div>
        <?php else: ?>
          <div class="form-text">Numbers starting with 0, 1, 2, 3, 4, or 5 will show Invalid Phone Number.</div>
        <?php endif; ?>
      </div>

      <div class="col-md-6">
        <label for="gender" class="form-label">Gender *</label>
        <select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender" required>
          <option value="">Select gender...</option>
          <?php foreach (['Female', 'Male', 'Other'] as $g): ?>
            <option value="<?= h($g) ?>" <?= $formData['gender'] === $g ? 'selected' : '' ?>><?= h($g) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['gender'])): ?>
          <div class="invalid-feedback"><?= h($errors['gender']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <label for="department" class="form-label">Department *</label>
        <select class="form-select <?= isset($errors['department']) ? 'is-invalid' : '' ?>" id="department" name="department" required>
          <option value="">Select department...</option>
          <?php foreach (['Computer Science', 'Computer Applications', 'Commerce', 'Management', 'Electronics'] as $dept): ?>
            <option value="<?= h($dept) ?>" <?= $formData['department'] === $dept ? 'selected' : '' ?>><?= h($dept) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['department'])): ?>
          <div class="invalid-feedback"><?= h($errors['department']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <label for="year" class="form-label">Year of Study *</label>
        <select class="form-select <?= isset($errors['year']) ? 'is-invalid' : '' ?>" id="year" name="year" required>
          <option value="">Select year...</option>
          <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $yr): ?>
            <option value="<?= h($yr) ?>" <?= $formData['year'] === $yr ? 'selected' : '' ?>><?= h($yr) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['year'])): ?>
          <div class="invalid-feedback"><?= h($errors['year']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <label for="course_id" class="form-label">Course Selection *</label>
        <select class="form-select <?= isset($errors['course_id']) ? 'is-invalid' : '' ?>" id="course_id" name="course_id" required>
          <option value="">Select a course...</option>
          <?php foreach ($_SESSION['courses'] as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $formData['course_id'] === (string)$c['id'] ? 'selected' : '' ?>>
              <?= h($c['name']) ?> (<?= h($c['code']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['course_id'])): ?>
          <div class="invalid-feedback"><?= h($errors['course_id']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-12">
        <label for="address" class="form-label">Address *</label>
        <textarea
          class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
          id="address"
          name="address"
          rows="3"
          placeholder="Street, city, state, postal code"
          required
        ><?= h($formData['address']) ?></textarea>
        <?php if (isset($errors['address'])): ?>
          <div class="invalid-feedback"><?= h($errors['address']) ?></div>
        <?php endif; ?>      
      </div>
      <div class="col-md-6">
        <label for="student_photo" class="form-label">Student Photo</label>
        <input
          type="file"
          class="form-control"
          id="student_photo"
          name="student_photo"
          accept=".jpg,.jpeg,.png"
        />
        <div class="form-text">
          Only JPG and PNG files. Maximum size: 2 MB.
        </div>
      </div>
    </div>
<div class="d-flex flex-wrap gap-2 justify-content-end mt-4 pt-3 border-top">
      <a href="add-student.php" class="btn btn-outline-secondary px-4">Reset</a>
      <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check2-circle me-1"></i> Submit Student (POST)
      </button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
