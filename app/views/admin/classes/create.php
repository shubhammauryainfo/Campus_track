<?php
// app/views/admin/classes/create.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Create Class</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/admin/classes')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Class Name</label>
                        <input class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Section</label>
                        <input class="form-control" name="section">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Academic Year</label>
                        <input class="form-control" name="academic_year" placeholder="2025/2026" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Create</button>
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
