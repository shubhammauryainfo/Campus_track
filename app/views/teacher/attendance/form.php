<?php
// app/views/teacher/attendance/form.php

ob_start();
?>
<div class="card card-shadow">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h5 mb-1">Mark Attendance</h1>
                <p class="text-muted mb-0">Subject: <?= htmlspecialchars($subject['name']) ?> (<?= htmlspecialchars($subject['code']) ?>)</p>
            </div>
            <span class="badge text-bg-secondary"><?= htmlspecialchars($date) ?></span>
        </div>
        <form method="POST" action="<?= htmlspecialchars(url('/teacher/attendance/save')) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="subject_id" value="<?= (int)$subject['id'] ?>">
            <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($date) ?>">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Roll No</th>
                            <th>Status</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <?php
                                $studentId = (int)$student['id'];
                                $existingRow = $existing[$studentId] ?? null;
                                $selected = $existingRow['status'] ?? 'present';
                                $reason = $existingRow['reason'] ?? '';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['roll_number']) ?></td>
                                <td>
                                    <select class="form-select form-select-sm" name="status[<?= $studentId ?>]">
                                        <option value="present" <?= $selected === 'present' ? 'selected' : '' ?>>Present</option>
                                        <option value="absent" <?= $selected === 'absent' ? 'selected' : '' ?>>Absent</option>
                                        <option value="late" <?= $selected === 'late' ? 'selected' : '' ?>>Late</option>
                                    </select>
                                </td>
                                <td>
                                    <input class="form-control form-control-sm" name="reason[<?= $studentId ?>]" value="<?= htmlspecialchars($reason) ?>" placeholder="Optional">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary" type="submit">Save Attendance</button>
            <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/teacher/attendance')) ?>">Back</a>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
