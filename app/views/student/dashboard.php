<?php
// app/views/student/dashboard.php

ob_start();
?>
<div class="row g-3">
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4">Student Dashboard</h1>
                <p class="text-muted mb-0">Recent attendance</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Present</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)$present_count ?></p>
                <p class="text-muted mb-0">Classes attended</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Absent</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)$absent_count ?></p>
                <p class="text-muted mb-0">Missed classes</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Late</h2>
                <p class="display-6 fw-semibold mb-1"><?= (int)$late_count ?></p>
                <p class="text-muted mb-0">Late check-ins</p>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body">
                <?php if (empty($attendance)): ?>
                    <p class="mb-0">No attendance records yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendance as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['attendance_date']) ?></td>
                                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                        <td><?= htmlspecialchars($row['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
