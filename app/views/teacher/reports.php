<?php
// app/views/teacher/reports.php

ob_start();
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h5 mb-3">Attendance Reports</h1>
                <form method="GET" action="<?= htmlspecialchars(url('/teacher/reports')) ?>">
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select class="form-select" name="subject_id" required>
                            <option value="">Select subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= (int)$subject['id'] ?>" <?= (int)$subject_id === (int)$subject['id'] ? 'selected' : '' ?>><?= htmlspecialchars($subject['name']) ?> (<?= htmlspecialchars($subject['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">Load Summary</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-shadow">
            <div class="card-body">
                <h2 class="h6">Summary</h2>
                <?php if (empty($summary)): ?>
                    <p class="text-muted">Select a subject to view summary.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Late</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($summary as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['attendance_date']) ?></td>
                                        <td><?= (int)$row['total'] ?></td>
                                        <td><?= (int)$row['present_count'] ?></td>
                                        <td><?= (int)$row['absent_count'] ?></td>
                                        <td><?= (int)$row['late_count'] ?></td>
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
