<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle  = 'Admin Profile';
$topbarText = 'Admin Profile';
$activePage = 'profile';

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = trim($_POST['role'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid name and email address.';
    } elseif ($phone !== '' && !preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $error = 'Invalid Phone Number — must be 10 digits starting with 6, 7, 8, or 9.';
    } else {
        $_SESSION['admin'] = compact('name', 'email', 'role', 'department', 'phone');
        $message = 'Admin profile updated for this session.';
    }
}

$admin = $_SESSION['admin'];

include __DIR__ . '/includes/header.php';
?>

<div class="panel-card overflow-hidden mb-4">
  <div class="profile-banner">
    <img src="images/campus-banner.jpg" alt="Campus banner" />
  </div>
  <div class="px-4 pb-4">
    <div class="d-flex flex-wrap align-items-end gap-3">
      <img src="images/admin-avatar.jpg" alt="Admin portrait" class="profile-avatar-lg" />
      <div class="pb-1">
        <h2 class="h5 fw-bold mb-0"><?= h($admin['name']) ?></h2>
        <div class="small text-muted"><?= h($admin['role'] ?? '') ?> · <?= h($admin['email']) ?></div>
      </div>
    </div>
  </div>
</div>

<?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<?php if ($message !== ''): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>

<div class="panel-card p-4 mb-4">
  <h3 class="h6 fw-bold mb-3">Profile Details (POST)</h3>
  <form method="POST" action="profile.php">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" class="form-control" name="name" value="<?= h($admin['name']) ?>" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Email Address *</label>
        <input type="email" class="form-control" name="email" value="<?= h($admin['email']) ?>" required />
      </div>
      <div class="col-md-4">
        <label class="form-label">Designation</label>
        <input type="text" class="form-control" name="role" value="<?= h($admin['role'] ?? '') ?>" />
      </div>
      <div class="col-md-4">
        <label class="form-label">Department</label>
        <input type="text" class="form-control" name="department" value="<?= h($admin['department'] ?? '') ?>" />
      </div>
      <div class="col-md-4">
        <label class="form-label">Phone Number</label>
        <input type="tel" class="form-control font-mono" name="phone" value="<?= h($admin['phone'] ?? '') ?>" maxlength="10" />
      </div>
    </div>
    <div class="mt-4">
      <button type="submit" class="btn btn-primary">Save Profile</button>
    </div>
  </form>
</div>

<section class="panel-card p-4" id="database-plan">
  <h3 class="h6 fw-bold mb-1">Database Table Plan (Future Integration — Not Connected Today)</h3>
  <p class="small text-muted mb-0">See <code>database-schema.sql</code> for the planned MySQL tables with Primary Key &amp; Foreign Key constraints.</p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
