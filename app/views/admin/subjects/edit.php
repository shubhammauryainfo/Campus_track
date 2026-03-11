<?php
// app/views/admin/subjects/edit.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Edit Subject</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/admin/subjects/update')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$subject['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Class</label>
                        <select class="form-select" name="class_id" required>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= (int)$class['id'] ?>" <?= (int)$class['id'] === (int)$subject['class_id'] ? 'selected' : '' ?>><?= htmlspecialchars($class['name']) ?> <?= htmlspecialchars($class['section']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input class="form-control" name="name" value="<?= htmlspecialchars($subject['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input class="form-control" name="code" value="<?= htmlspecialchars($subject['code']) ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/subjects')) ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
