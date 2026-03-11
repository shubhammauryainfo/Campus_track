<?php
// app/models/Subject.php

require_once __DIR__ . '/../../config/db.php';

class Subject
{
    public static function allWithClass(): array
    {
        $stmt = db()->query('SELECT subjects.id, subjects.name, subjects.code, classes.name AS class_name, classes.section FROM subjects JOIN classes ON classes.id = subjects.class_id WHERE subjects.deleted_at IS NULL AND classes.deleted_at IS NULL ORDER BY subjects.id DESC');
        return $stmt->fetchAll();
    }

    public static function all(): array
    {
        $stmt = db()->query('SELECT id, class_id, name, code FROM subjects WHERE deleted_at IS NULL ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT id, class_id, name, code FROM subjects WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare('INSERT INTO subjects (class_id, name, code) VALUES (:class_id, :name, :code)');
        $stmt->execute([
            'class_id' => $data['class_id'],
            'name' => $data['name'],
            'code' => $data['code'],
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE subjects SET class_id = :class_id, name = :name, code = :code WHERE id = :id');
        $stmt->execute([
            'class_id' => $data['class_id'],
            'name' => $data['name'],
            'code' => $data['code'],
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('UPDATE subjects SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allDeleted(): array
    {
        $stmt = db()->query('SELECT subjects.id, subjects.name, subjects.code, subjects.deleted_at, classes.name AS class_name, classes.section FROM subjects JOIN classes ON classes.id = subjects.class_id WHERE subjects.deleted_at IS NOT NULL ORDER BY subjects.deleted_at DESC');
        return $stmt->fetchAll();
    }

    public static function restore(int $id): void
    {
        $stmt = db()->prepare('UPDATE subjects SET deleted_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function purge(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $pdo->prepare('DELETE FROM attendance WHERE subject_id = :subject_id')->execute(['subject_id' => $id]);
            $pdo->prepare('DELETE FROM teacher_subjects WHERE subject_id = :subject_id')->execute(['subject_id' => $id]);
            $pdo->prepare('DELETE FROM subjects WHERE id = :id')->execute(['id' => $id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
