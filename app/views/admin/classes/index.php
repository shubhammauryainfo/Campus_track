<?php
// app/views/admin/classes/index.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Classes</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/classes/trash')) ?>">Trash</a>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url('/admin/classes/create')) ?>">Add Class</a>
    </div>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Section</th>
                        <th>Academic Year</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><?= htmlspecialchars($class['name']) ?></td>
                            <td><?= htmlspecialchars($class['section']) ?></td>
                            <td><?= htmlspecialchars($class['academic_year']) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/classes/edit')) ?>?id=<?= (int)$class['id'] ?>">Edit</a>
                                <form method="POST" action="<?= htmlspecialchars(url('/admin/classes/delete')) ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this class?')">Delete</button>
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
