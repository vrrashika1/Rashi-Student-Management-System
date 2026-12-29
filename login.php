
<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/db.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {

        $stmt = $conn->prepare(
            "SELECT id, username, password_hash
             FROM admins WHERE username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin'] = [
                'name' => $admin['username'],
                'username' => $admin['username'],
                'email' => ''
            ];

            header('Location: index.php');
            exit;

        } else {
            $error = 'Invalid username or password.';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - Rashi SMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">
</head>

<body>

<div class="login-shell">

    <div class="login-visual">
        <img src="images/campus-banner.jpg" alt="College Campus">

        <div class="login-visual-content">
            <h1>Rashi College Portal</h1>
            <p>Academic records, admissions, and courses management.</p>
        </div>
    </div>

    <div class="login-form-pane">

        <div class="login-card">

            <div class="d-flex align-items-center gap-3 mb-4">
                <img src="images/college-crest.jpg"
                     width="44" height="44" alt="College Logo">

                <div>
                    <h2 class="h5 fw-bold mb-0">Admin Sign In</h2>
                    <p class="small text-muted mb-0">
                        Rashi - Student Management System
                    </p>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        value="<?= h($username) ?>"
                        placeholder="Enter username"
                        autocomplete="username"
                        required
                        style="display:block;width:100%;"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="current-password"
                        required
                        style="display:block;width:100%;"
                    >
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-2 fw-semibold">
                    Sign In to Dashboard
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
