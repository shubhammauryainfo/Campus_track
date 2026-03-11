<?php
// app/views/admin/students/trash.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Students Trash</h1>
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/students')) ?>">Back</a>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <?php if (empty($students)): ?>
            <p class="mb-0">Trash is empty.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Class</th>
                            <th>Roll</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= htmlspecialchars($student['class_name']) ?> <?= htmlspecialchars($student['section']) ?></td>
                                <td><?= htmlspecialchars($student['roll_number']) ?></td>
                                <td><?= htmlspecialchars($student['deleted_at']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/students/restore')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                    </form>
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/students/purge')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this student?')">Purge</button>
                                    </form>
                                </td>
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
require __DIR__ . '/../../layouts/dashboard.php';
