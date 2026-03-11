<?php
// app/views/layouts/dashboard.php

$role = Auth::user()['role'] ?? '';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$menuTitle = 'Menu';
$menu = [];

if ($role === 'admin') {
    $menuTitle = 'Admin Menu';
    $menu = [
        ['label' => 'Dashboard', 'href' => url('/admin'), 'icon' => 'bi-speedometer2'],
        ['label' => 'Users', 'href' => url('/admin/users'), 'icon' => 'bi-people'],
        ['label' => 'Teachers', 'href' => url('/admin/teachers'), 'icon' => 'bi-mortarboard'],
        ['label' => 'Students', 'href' => url('/admin/students'), 'icon' => 'bi-person-badge'],
        ['label' => 'Classes', 'href' => url('/admin/classes'), 'icon' => 'bi-diagram-3'],
        ['label' => 'Subjects', 'href' => url('/admin/subjects'), 'icon' => 'bi-book'],
        ['label' => 'Assignments', 'href' => url('/admin/assignments'), 'icon' => 'bi-journal-text'],
        ['label' => 'Leaves', 'href' => url('/admin/leaves'), 'icon' => 'bi-calendar-check'],
    ];
} elseif ($role === 'teacher') {
    $menuTitle = 'Teacher Menu';
    $menu = [
        ['label' => 'Dashboard', 'href' => url('/teacher'), 'icon' => 'bi-speedometer2'],
        ['label' => 'Attendance', 'href' => url('/teacher/attendance'), 'icon' => 'bi-check2-square'],
        ['label' => 'Reports', 'href' => url('/teacher/reports'), 'icon' => 'bi-bar-chart'],
    ];
} elseif ($role === 'student') {
    $menuTitle = 'Student Menu';
    $menu = [
        ['label' => 'Dashboard', 'href' => url('/student'), 'icon' => 'bi-speedometer2'],
        ['label' => 'Attendance', 'href' => url('/student/attendance'), 'icon' => 'bi-clipboard-check'],
        ['label' => 'Leaves', 'href' => url('/student/leaves'), 'icon' => 'bi-envelope-paper'],
        ['label' => 'Notifications', 'href' => url('/student/notifications'), 'icon' => 'bi-bell'],
    ];
}

$renderMenu = function (array $menu, string $currentPath): void {
    foreach ($menu as $item) {
        $active = $currentPath === $item['href'] ? ' active' : '';
        $label = htmlspecialchars($item['label']);
        $href = htmlspecialchars($item['href']);
        $icon = htmlspecialchars($item['icon']);
        echo "<a class=\"list-group-item{$active}\" href=\"{$href}\"><i class=\"bi {$icon}\"></i>{$label}</a>";
    }
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Campus Track Dashboard') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(asset('favicon.svg')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/app.css')) ?>">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= htmlspecialchars(url('/')) ?>">Campus Track</a>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#dashboardSidebar">
                    <i class="bi bi-list"></i> Menu
                </button>
                <?php if (Auth::check()): ?>
                    <span class="text-light small d-none d-md-inline"><?= htmlspecialchars(Auth::user()['name'] ?? 'User') ?></span>
                    <form method="POST" action="<?= htmlspecialchars(url('/logout')) ?>" class="d-inline">
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="dashboardSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><?= htmlspecialchars($menuTitle) ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body ct-sidebar">
            <div class="list-group list-group-flush">
                <?php $renderMenu($menu, $currentPath); ?>
            </div>
        </div>
    </div>

    <main class="container-fluid py-4">
        <div class="row g-4">
            <aside class="col-lg-3 d-none d-lg-block">
                <div class="card card-shadow ct-sidebar">
                    <div class="card-body">
                        <h2 class="h6 text-uppercase text-muted mb-3"><?= htmlspecialchars($menuTitle) ?></h2>
                        <div class="list-group list-group-flush">
                            <?php $renderMenu($menu, $currentPath); ?>
                        </div>
                    </div>
                </div>
            </aside>
            <div class="col-12 col-lg-9">
                <?= $content ?? '' ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
