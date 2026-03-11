<?php
// app/models/User.php

require_once __DIR__ . '/../../config/db.php';

class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT users.id, users.name, users.email, users.password_hash, roles.name AS role FROM users JOIN roles ON roles.id = users.role_id WHERE users.email = :email AND users.deleted_at IS NULL LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function allWithRole(): array
    {
        $stmt = db()->query('SELECT users.id, users.name, users.email, users.status, roles.name AS role FROM users JOIN roles ON roles.id = users.role_id WHERE users.deleted_at IS NULL ORDER BY users.id DESC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT users.id, users.name, users.email, users.status, users.role_id FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare('INSERT INTO users (role_id, name, email, password_hash, status) VALUES (:role_id, :name, :email, :password_hash, :status)');
        $stmt->execute([
            'role_id' => $data['role_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'status' => $data['status'],
        ]);

        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE users SET role_id = :role_id, name = :name, email = :email, status = :status WHERE id = :id');
        $stmt->execute([
            'role_id' => $data['role_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
            'id' => $id,
        ]);
    }

    public static function updatePassword(int $id, string $hash): void
    {
        $stmt = db()->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
        $stmt->execute([
            'password_hash' => $hash,
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('UPDATE users SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allDeleted(): array
    {
        $stmt = db()->query('SELECT users.id, users.name, users.email, users.status, roles.name AS role, users.deleted_at FROM users JOIN roles ON roles.id = users.role_id WHERE users.deleted_at IS NOT NULL ORDER BY users.deleted_at DESC');
        return $stmt->fetchAll();
    }

    public static function restore(int $id): void
    {
        $stmt = db()->prepare('UPDATE users SET deleted_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function purge(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $teacher = $pdo->prepare('SELECT id FROM teachers WHERE user_id = :user_id LIMIT 1');
            $teacher->execute(['user_id' => $id]);
            $teacherRow = $teacher->fetch();

            if ($teacherRow) {
                $teacherId = (int)$teacherRow['id'];
                $pdo->prepare('DELETE FROM teacher_subjects WHERE teacher_id = :teacher_id')->execute(['teacher_id' => $teacherId]);
                $pdo->prepare('DELETE FROM teachers WHERE id = :id')->execute(['id' => $teacherId]);
            }

            $student = $pdo->prepare('SELECT id FROM students WHERE user_id = :user_id LIMIT 1');
            $student->execute(['user_id' => $id]);
            $studentRow = $student->fetch();

            if ($studentRow) {
                $studentId = (int)$studentRow['id'];
                $pdo->prepare('DELETE FROM attendance WHERE student_id = :student_id')->execute(['student_id' => $studentId]);
                $pdo->prepare('DELETE FROM leave_requests WHERE student_id = :student_id')->execute(['student_id' => $studentId]);
                $pdo->prepare('DELETE FROM students WHERE id = :id')->execute(['id' => $studentId]);
            }

            $pdo->prepare('DELETE FROM attendance WHERE marked_by = :user_id')->execute(['user_id' => $id]);
            $pdo->prepare('DELETE FROM notifications WHERE user_id = :user_id')->execute(['user_id' => $id]);
            $pdo->prepare('DELETE FROM leave_requests WHERE reviewed_by = :user_id')->execute(['user_id' => $id]);
            $pdo->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $id]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
