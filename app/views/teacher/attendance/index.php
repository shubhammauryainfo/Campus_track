<?php
// app/views/teacher/attendance/index.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Take Attendance</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/teacher/attendance/load')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select class="form-select" name="subject_id" required>
                            <option value="">Select subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= (int)$subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?> (<?= htmlspecialchars($subject['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input class="form-control" type="date" name="attendance_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Load Students</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
