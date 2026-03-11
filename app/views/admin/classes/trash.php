<?php
// app/views/admin/classes/trash.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Classes Trash</h1>
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/classes')) ?>">Back</a>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <?php if (empty($classes)): ?>
            <p class="mb-0">Trash is empty.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Section</th>
                            <th>Academic Year</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><?= htmlspecialchars($class['name']) ?></td>
                                <td><?= htmlspecialchars($class['section']) ?></td>
                                <td><?= htmlspecialchars($class['academic_year']) ?></td>
                                <td><?= htmlspecialchars($class['deleted_at']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/classes/restore')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                    </form>
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/classes/purge')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this class?')">Purge</button>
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
