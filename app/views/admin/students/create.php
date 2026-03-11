<?php
// app/views/admin/students/create.php

ob_start();
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h4 mb-3">Add Student</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/admin/students')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">User</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Select student user</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= (int)$user['id'] ?>"><?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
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
                        <label class="form-label">Roll Number</label>
                        <input class="form-control" name="roll_number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Guardian Name</label>
                        <input class="form-control" name="guardian_name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Guardian Contact</label>
                        <input class="form-control" name="guardian_contact">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin/students')) ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/dashboard.php';
