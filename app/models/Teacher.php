<?php
// app/models/Teacher.php

require_once __DIR__ . '/../../config/db.php';

class Teacher
{
    public static function all(): array
    {
        $stmt = db()->query('SELECT teachers.id, teachers.user_id, users.name, users.email, teachers.employee_id, teachers.department FROM teachers JOIN users ON users.id = teachers.user_id WHERE teachers.deleted_at IS NULL AND users.deleted_at IS NULL ORDER BY users.name');
        return $stmt->fetchAll();
    }

    public static function availableUsers(): array
    {
        $stmt = db()->query("SELECT users.id, users.name, users.email FROM users JOIN roles ON roles.id = users.role_id LEFT JOIN teachers ON teachers.user_id = users.id AND teachers.deleted_at IS NULL WHERE roles.name = 'teacher' AND users.deleted_at IS NULL AND teachers.id IS NULL ORDER BY users.name");
        return $stmt->fetchAll();
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare('INSERT INTO teachers (user_id, employee_id, department) VALUES (:user_id, :employee_id, :department)');
        $stmt->execute([
            'user_id' => $data['user_id'],
            'employee_id' => $data['employee_id'],
            'department' => $data['department'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('UPDATE teachers SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allDeleted(): array
    {
        $stmt = db()->query('SELECT teachers.id, teachers.user_id, users.name, users.email, teachers.employee_id, teachers.department, teachers.deleted_at FROM teachers JOIN users ON users.id = teachers.user_id WHERE teachers.deleted_at IS NOT NULL ORDER BY teachers.deleted_at DESC');
        return $stmt->fetchAll();
    }

    public static function restore(int $id): void
    {
        $stmt = db()->prepare('UPDATE teachers SET deleted_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function purge(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $pdo->prepare('DELETE FROM teacher_subjects WHERE teacher_id = :teacher_id')->execute(['teacher_id' => $id]);
            $pdo->prepare('DELETE FROM teachers WHERE id = :id')->execute(['id' => $id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findByUserId(int $userId): ?array
    {
        $stmt = db()->prepare('SELECT id, user_id FROM teachers WHERE user_id = :user_id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
