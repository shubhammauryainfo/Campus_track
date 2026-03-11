<?php
// app/views/admin/classes/edit.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Edit Class</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/admin/classes/update')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Class Name</label>
                        <input class="form-control" name="name" value="<?= htmlspecialchars($class['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Section</label>
                        <input class="form-control" name="section" value="<?= htmlspecialchars($class['section']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Academic Year</label>
                        <input class="form-control" name="academic_year" value="<?= htmlspecialchars($class['academic_year']) ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/classes')) ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
