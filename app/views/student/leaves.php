<?php
// app/views/student/leaves.php

ob_start();
?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card card-shadow">
            <div class="card-body">
                <h1 class="h5 mb-3">Request Leave</h1>
                <form method="POST" action="<?= htmlspecialchars(url('/student/leaves')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">From</label>
                        <input class="form-control" type="date" name="from_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To</label>
                        <input class="form-control" type="date" name="to_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea class="form-control" name="reason" rows="3" required></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-shadow">
            <div class="card-body">
                <h2 class="h6">My Leave Requests</h2>
                <?php if (empty($leaves)): ?>
                    <p class="mb-0">No leave requests yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leaves as $leave): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($leave['from_date']) ?></td>
                                        <td><?= htmlspecialchars($leave['to_date']) ?></td>
                                        <td><?= htmlspecialchars($leave['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
