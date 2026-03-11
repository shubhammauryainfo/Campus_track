<?php
// app/models/ClassModel.php

require_once __DIR__ . '/../../config/db.php';

class ClassModel
{
    public static function all(): array
    {
        $stmt = db()->query('SELECT id, name, section, academic_year FROM classes WHERE deleted_at IS NULL ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT id, name, section, academic_year FROM classes WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare('INSERT INTO classes (name, section, academic_year) VALUES (:name, :section, :academic_year)');
        $stmt->execute([
            'name' => $data['name'],
            'section' => $data['section'],
            'academic_year' => $data['academic_year'],
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE classes SET name = :name, section = :section, academic_year = :academic_year WHERE id = :id');
        $stmt->execute([
            'name' => $data['name'],
            'section' => $data['section'],
            'academic_year' => $data['academic_year'],
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('UPDATE classes SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allDeleted(): array
    {
        $stmt = db()->query('SELECT id, name, section, academic_year, deleted_at FROM classes WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC');
        return $stmt->fetchAll();
    }

    public static function restore(int $id): void
    {
        $stmt = db()->prepare('UPDATE classes SET deleted_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function purge(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $subjectStmt = $pdo->prepare('SELECT id FROM subjects WHERE class_id = :class_id');
            $subjectStmt->execute(['class_id' => $id]);
            $subjectIds = $subjectStmt->fetchAll();

            foreach ($subjectIds as $subject) {
                $subjectId = (int)$subject['id'];
                $pdo->prepare('DELETE FROM attendance WHERE subject_id = :subject_id')->execute(['subject_id' => $subjectId]);
                $pdo->prepare('DELETE FROM teacher_subjects WHERE subject_id = :subject_id')->execute(['subject_id' => $subjectId]);
            }

            $pdo->prepare('DELETE FROM subjects WHERE class_id = :class_id')->execute(['class_id' => $id]);

            $studentStmt = $pdo->prepare('SELECT id FROM students WHERE class_id = :class_id');
            $studentStmt->execute(['class_id' => $id]);
            $studentIds = $studentStmt->fetchAll();

            foreach ($studentIds as $student) {
                $studentId = (int)$student['id'];
                $pdo->prepare('DELETE FROM attendance WHERE student_id = :student_id')->execute(['student_id' => $studentId]);
                $pdo->prepare('DELETE FROM leave_requests WHERE student_id = :student_id')->execute(['student_id' => $studentId]);
            }

            $pdo->prepare('DELETE FROM students WHERE class_id = :class_id')->execute(['class_id' => $id]);
            $pdo->prepare('DELETE FROM classes WHERE id = :id')->execute(['id' => $id]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
