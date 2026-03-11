<?php
// app/views/student/attendance.php

ob_start();
?>
<div class="card card-shadow">
    <div class="card-body">
        <h1 class="h4 mb-3">My Attendance</h1>
        <?php if (empty($attendance)): ?>
            <p class="mb-0">No attendance records available.</p>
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
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
