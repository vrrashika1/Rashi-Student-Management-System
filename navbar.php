
<?php
$activePage = $activePage ?? 'dashboard';

$admin = $_SESSION['admin'] ?? [
    'name'  => 'Admin',
    'email' => 'admin@example.com',
];

$adminName = $admin['name'] ?? $admin['username'] ?? 'Admin';
$adminEmail = $admin['email'] ?? 'admin@example.com';

?>

<aside class="sidebar" id="sidebar">

    <a href="index.php" class="sidebar-brand">
        <img src="images/college-crest.jpg" alt="Rashi crest">

        <div>
            <div class="sidebar-brand-title">Rashi SMS</div>
            <div class="sidebar-brand-sub">College Administration</div>
        </div>
    </a>

    <nav class="sidebar-nav" aria-label="Main navigation">

        <div class="sidebar-section-label">Menu</div>

        <a href="index.php" class="sidebar-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <a href="students.php" class="sidebar-link <?= $activePage === 'students' ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            <span>Student List</span>
        </a>

        <a href="add-student.php" class="sidebar-link <?= $activePage === 'add-student' ? 'active' : '' ?>">
            <i class="bi bi-person-plus"></i>
            <span>Add Student</span>
        </a>

        <a href="courses.php" class="sidebar-link <?= $activePage === 'courses' ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i>
            <span>Courses</span>
        </a>

        <a href="marks.php" class="sidebar-link <?= $activePage === 'marks' ? 'active' : '' ?>">
            <i class="bi bi-award"></i>
            <span>Marks Entry</span>
        </a>

        <div class="sidebar-section-label mt-3">Account</div>

        <a href="profile.php" class="sidebar-link <?= $activePage === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i>
            <span>Admin Profile</span>
        </a>

        <a href="logout.php" class="sidebar-link">
            <i class="bi bi-box-arrow-left"></i>
            <span>Sign Out</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">

            <img src="images/admin-avatar.jpg"
                 alt="Admin portrait"
                 width="34"
                 height="34"
                 class="rounded-circle border"
                 style="object-fit:cover;">

            <div class="overflow-hidden">
                <div class="small fw-semibold text-truncate">
                    <?= htmlspecialchars($adminName) ?>
                </div>

                <div class="text-muted text-truncate" style="font-size:0.74rem;">
                    <?= htmlspecialchars($adminEmail) ?>
                </div>
            </div>

        </div>
    </div>

</aside>
