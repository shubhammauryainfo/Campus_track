<?php
// app/views/admin/subjects/create.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Create Subject</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/admin/subjects')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Class</label>
                        <select class="form-select" name="class_id" required>
                            <option value="">Select class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= (int)$class['id'] ?>"><?= htmlspecialchars($class['name']) ?> <?= htmlspecialchars($class['section']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input class="form-control" name="code" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Create</button>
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
