<?php
/**
 * Shared Header Include — includes/header.php
 * Included at the top of every page.
 */
$pageTitle  = $pageTitle  ?? 'Rashi Student Management System';
$topbarText = $topbarText ?? 'Dashboard';
$activePage = $activePage ?? 'dashboard';
$admin      = $_SESSION['admin'] ?? [
    'name'  => 'Rashi Verma',
    'email' => 'admin@rashi.edu',
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= h($pageTitle) ?> — Rashi Student Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body data-page="<?= h($activePage) ?>">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="app-shell">
      <?php include __DIR__ . '/navbar.php'; ?>
      <div class="main-wrapper">
        <header class="topbar">
          <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-light btn-sm d-lg-none" id="sidebarToggle" aria-label="Toggle navigation">
              <i class="bi bi-list fs-5"></i>
            </button>
            <h1 class="topbar-title"><?= h($topbarText) ?></h1>
          </div>
          <div class="d-flex align-items-center gap-2">
            <?php if ($activePage !== 'add-student'): ?>
              <a href="add-student.php" class="btn btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i> Add Student
              </a>
            <?php else: ?>
              <a href="students.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Students
              </a>
            <?php endif; ?>
            <a href="profile.php" class="d-flex align-items-center gap-2 text-decoration-none text-dark ms-2">
              <img src="images/admin-avatar.jpg" alt="Admin portrait" class="topbar-avatar" />
              <span class="small fw-medium d-none d-md-inline"><?= h($admin['name']) ?></span>
            </a>
          </div>
        </header>
        <main class="content-area">
