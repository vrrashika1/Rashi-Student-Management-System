<?php
require_once __DIR__ . '/includes/data.php';

$error = '';
$email = 'admin@rashi.edu';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid admin email address.';
    } elseif (strlen($password) < 4) {
        $error = 'Password must be at least 4 characters.';
    } else {
        $_SESSION['logged_in'] = true;
        $_SESSION['admin']['email'] = $email;
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login — Rashi Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body>
    <div class="login-shell">
      <div class="login-visual">
        <img src="images/campus-banner.jpg" alt="Modern university campus building" />
        <div class="login-visual-content">
          <h1 class="fw-bold mb-3">Rashi College Portal</h1>
          <p class="mb-0">Academic records, admissions, and courses managed with clean PHP templates (no database required).</p>
        </div>
      </div>
      <div class="login-form-pane">
        <div class="login-card">
          <div class="d-flex align-items-center gap-3 mb-4">
            <img src="images/college-crest.jpg" alt="Rashi crest" width="44" height="44" class="rounded-3 border" style="object-fit:contain;padding:2px;" />
            <div>
              <h2 class="h5 fw-bold mb-0">Admin Sign In</h2>
              <p class="small text-muted mb-0">Rashi - Student Management System</p>
            </div>
          </div>

          <?php if ($error !== ''): ?>
            <div class="alert alert-danger small"><?= h($error) ?></div>
          <?php endif; ?>

          <form method="POST" action="login.php" novalidate>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" class="form-control" name="email" value="<?= h($email) ?>" required />
            </div>
            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" value="admin123" required />
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In to Dashboard</button>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>
