<?php
// app/views/admin/dashboard.php

ob_start();
?>
<div class="row g-3">
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4">Admin Dashboard</h1>
                <p class="mb-0">Welcome, <?= htmlspecialchars($user['name'] ?? 'Admin') ?>.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Users</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)($stats['users'] ?? 0) ?></p>
                <p class="text-muted mb-0">Total accounts</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Classes</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)($stats['classes'] ?? 0) ?></p>
                <p class="text-muted mb-0">Active classes</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Subjects</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)($stats['subjects'] ?? 0) ?></p>
                <p class="text-muted mb-0">Offered subjects</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">Users</h2>
                <p class="text-muted mb-3">Create and manage roles.</p>
                <a class="btn btn-sm btn-primary" href="<?= htmlspecialchars(url('/admin/users')) ?>">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">Classes</h2>
                <p class="text-muted mb-3">Set academic classes.</p>
                <a class="btn btn-sm btn-primary" href="<?= htmlspecialchars(url('/admin/classes')) ?>">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">Subjects</h2>
                <p class="text-muted mb-3">Define subjects.</p>
                <a class="btn btn-sm btn-primary" href="<?= htmlspecialchars(url('/admin/subjects')) ?>">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">Assignments</h2>
                <p class="text-muted mb-3">Assign subjects to teachers.</p>
                <a class="btn btn-sm btn-primary" href="<?= htmlspecialchars(url('/admin/assignments')) ?>">Manage</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
