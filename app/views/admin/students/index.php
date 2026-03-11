<?php
// app/views/admin/students/index.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Students</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/students/trash')) ?>">Trash</a>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url('/admin/students/create')) ?>">Add Student</a>
    </div>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Roll</th>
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
                            <td class="text-end">
                                <form method="POST" action="<?= htmlspecialchars(url('/admin/students/delete')) ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this student?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
