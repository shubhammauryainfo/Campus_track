<?php
// app/views/teacher/dashboard.php

ob_start();
?>
<div class="row g-3">
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4">Teacher Dashboard</h1>
                <p class="mb-0 text-muted">Assigned subjects</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Subjects</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)$subject_count ?></p>
                <p class="text-muted mb-0">Assigned to you</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Today</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)$attendance_today ?></p>
                <p class="text-muted mb-0">Records marked</p>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body">
                <?php if (empty($subjects)): ?>
                    <p class="mb-0">No subjects assigned yet.</p>
                <?php else: ?>
                    <ul class="mb-0">
                        <?php foreach ($subjects as $subject): ?>
                            <li><?= htmlspecialchars($subject['name']) ?> (<?= htmlspecialchars($subject['code']) ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
