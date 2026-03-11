<?php
// app/models/Student.php

require_once __DIR__ . '/../../config/db.php';

class Student
{
    public static function all(): array
    {
        $stmt = db()->query('SELECT students.id, students.user_id, users.name, users.email, classes.name AS class_name, classes.section, students.roll_number FROM students JOIN users ON users.id = students.user_id JOIN classes ON classes.id = students.class_id WHERE students.deleted_at IS NULL AND users.deleted_at IS NULL AND classes.deleted_at IS NULL ORDER BY users.name');
        return $stmt->fetchAll();
    }

    public static function availableUsers(): array
    {
        $stmt = db()->query("SELECT users.id, users.name, users.email FROM users JOIN roles ON roles.id = users.role_id LEFT JOIN students ON students.user_id = users.id AND students.deleted_at IS NULL WHERE roles.name = 'student' AND users.deleted_at IS NULL AND students.id IS NULL ORDER BY users.name");
        return $stmt->fetchAll();
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare('INSERT INTO students (user_id, class_id, roll_number, guardian_name, guardian_contact) VALUES (:user_id, :class_id, :roll_number, :guardian_name, :guardian_contact)');
        $stmt->execute([
            'user_id' => $data['user_id'],
            'class_id' => $data['class_id'],
            'roll_number' => $data['roll_number'],
            'guardian_name' => $data['guardian_name'],
            'guardian_contact' => $data['guardian_contact'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('UPDATE students SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allDeleted(): array
    {
        $stmt = db()->query('SELECT students.id, students.user_id, users.name, users.email, classes.name AS class_name, classes.section, students.roll_number, students.deleted_at FROM students JOIN users ON users.id = students.user_id JOIN classes ON classes.id = students.class_id WHERE students.deleted_at IS NOT NULL ORDER BY students.deleted_at DESC');
        return $stmt->fetchAll();
    }

    public static function restore(int $id): void
    {
        $stmt = db()->prepare('UPDATE students SET deleted_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function purge(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $pdo->prepare('DELETE FROM attendance WHERE student_id = :student_id')->execute(['student_id' => $id]);
            $pdo->prepare('DELETE FROM leave_requests WHERE student_id = :student_id')->execute(['student_id' => $id]);
            $pdo->prepare('DELETE FROM students WHERE id = :id')->execute(['id' => $id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function allByClass(int $classId): array
    {
        $stmt = db()->prepare('SELECT students.id, users.name, students.roll_number FROM students JOIN users ON users.id = students.user_id WHERE students.class_id = :class_id AND students.deleted_at IS NULL AND users.deleted_at IS NULL ORDER BY users.name');
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll();
    }

    public static function findByUserId(int $userId): ?array
    {
        $stmt = db()->prepare('SELECT id, user_id, class_id FROM students WHERE user_id = :user_id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
