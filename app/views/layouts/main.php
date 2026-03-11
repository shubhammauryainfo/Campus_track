<?php
// app/views/layouts/main.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Campus Track') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(asset('favicon.svg')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/app.css')) ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= htmlspecialchars(url('/')) ?>">Campus Track</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if (Auth::check()): ?>
                        <?php $role = Auth::user()['role'] ?? ''; ?>
                        <?php if ($role === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin')) ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/users')) ?>">Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/teachers')) ?>">Teachers</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/students')) ?>">Students</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/classes')) ?>">Classes</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/subjects')) ?>">Subjects</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/assignments')) ?>">Assignments</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/admin/leaves')) ?>">Leaves</a></li>
                        <?php elseif ($role === 'teacher'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/teacher')) ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/teacher/attendance')) ?>">Attendance</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/teacher/reports')) ?>">Reports</a></li>
                        <?php elseif ($role === 'student'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/student')) ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/student/attendance')) ?>">Attendance</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/student/leaves')) ?>">Leaves</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(url('/student/notifications')) ?>">Notifications</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <div class="d-flex">
                    <?php if (Auth::check()): ?>
                        <form method="POST" action="<?= htmlspecialchars(url('/logout')) ?>">
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="<?= htmlspecialchars(url('/login')) ?>">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?= $content ?? '' ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
