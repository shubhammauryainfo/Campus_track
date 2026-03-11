<?php
// app/views/student/notifications.php

ob_start();
?>
<div class="card card-shadow">
    <div class="card-body">
        <h1 class="h4 mb-3">Notifications</h1>
        <?php if (empty($notifications)): ?>
            <p class="mb-0">No notifications yet.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($notifications as $note): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong><?= htmlspecialchars($note['title']) ?></strong>
                            <span class="text-muted small"><?= htmlspecialchars($note['created_at']) ?></span>
                        </div>
                        <div><?= htmlspecialchars($note['message']) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/dashboard.php';
