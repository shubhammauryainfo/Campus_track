<?php
// app/models/Notification.php

require_once __DIR__ . '/../../config/db.php';

class Notification
{
    public static function forUser(int $userId): array
    {
        $stmt = db()->prepare('SELECT id, title, message, is_read, created_at FROM notifications WHERE user_id = :user_id ORDER BY id DESC');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function create(int $userId, string $title, string $message): void
    {
        $stmt = db()->prepare('INSERT INTO notifications (user_id, title, message) VALUES (:user_id, :title, :message)');
        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
        ]);
    }
}
