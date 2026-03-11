<?php
// app/views/admin/teachers/trash.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Teachers Trash</h1>
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/teachers')) ?>">Back</a>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <?php if (empty($teachers)): ?>
            <p class="mb-0">Trash is empty.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr>
                                <td><?= htmlspecialchars($teacher['name']) ?></td>
                                <td><?= htmlspecialchars($teacher['email']) ?></td>
                                <td><?= htmlspecialchars($teacher['employee_id']) ?></td>
                                <td><?= htmlspecialchars($teacher['department']) ?></td>
                                <td><?= htmlspecialchars($teacher['deleted_at']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/teachers/restore')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$teacher['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                    </form>
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/teachers/purge')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$teacher['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this teacher?')">Purge</button>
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
