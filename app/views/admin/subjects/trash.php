<?php
// app/views/admin/subjects/trash.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Subjects Trash</h1>
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/subjects')) ?>">Back</a>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <?php if (empty($subjects)): ?>
            <p class="mb-0">Trash is empty.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Code</th>
                            <th>Class</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?= htmlspecialchars($subject['name']) ?></td>
                                <td><?= htmlspecialchars($subject['code']) ?></td>
                                <td><?= htmlspecialchars($subject['class_name']) ?> <?= htmlspecialchars($subject['section']) ?></td>
                                <td><?= htmlspecialchars($subject['deleted_at']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/subjects/restore')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$subject['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                    </form>
                                    <form method="POST" action="<?= htmlspecialchars(url('/admin/subjects/purge')) ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$subject['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this subject?')">Purge</button>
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
