<?php
// app/views/admin/leaves/index.php

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Leave Requests</h1>
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/admin')) ?>">Back</a>
</div>
<div class="card card-shadow">
    <div class="card-body">
        <?php if (empty($leaves)): ?>
            <p class="mb-0">No leave requests.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Reviewed</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaves as $leave): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($leave['student_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($leave['student_email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($leave['from_date']) ?></td>
                                <td><?= htmlspecialchars($leave['to_date']) ?></td>
                                <td><?= htmlspecialchars($leave['reason']) ?></td>
                                <td><?= htmlspecialchars($leave['status']) ?></td>
                                <td><?= htmlspecialchars($leave['reviewed_at'] ?? '—') ?></td>
                                <td class="text-end">
                                    <?php if ($leave['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= htmlspecialchars(url('/admin/leaves/update')) ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$leave['id'] ?>">
                                            <input type="hidden" name="student_user_id" value="<?= (int)$leave['user_id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button class="btn btn-sm btn-outline-success" type="submit">Approve</button>
                                        </form>
                                        <form method="POST" action="<?= htmlspecialchars(url('/admin/leaves/update')) ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$leave['id'] ?>">
                                            <input type="hidden" name="student_user_id" value="<?= (int)$leave['user_id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">No actions</span>
                                    <?php endif; ?>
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


