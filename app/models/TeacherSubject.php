<?php
// app/models/TeacherSubject.php

require_once __DIR__ . '/../../config/db.php';

class TeacherSubject
{
    public static function all(): array
    {
        $stmt = db()->query('SELECT teacher_subjects.id, users.name AS teacher_name, subjects.name AS subject_name, subjects.code FROM teacher_subjects JOIN teachers ON teachers.id = teacher_subjects.teacher_id JOIN users ON users.id = teachers.user_id JOIN subjects ON subjects.id = teacher_subjects.subject_id WHERE teachers.deleted_at IS NULL AND users.deleted_at IS NULL AND subjects.deleted_at IS NULL ORDER BY users.name');
        return $stmt->fetchAll();
    }

    public static function create(int $teacherId, int $subjectId): void
    {
        $stmt = db()->prepare('INSERT IGNORE INTO teacher_subjects (teacher_id, subject_id) VALUES (:teacher_id, :subject_id)');
        $stmt->execute([
            'teacher_id' => $teacherId,
            'subject_id' => $subjectId,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM teacher_subjects WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function subjectsForTeacher(int $teacherId): array
    {
        $stmt = db()->prepare('SELECT subjects.id, subjects.name, subjects.code, subjects.class_id FROM teacher_subjects JOIN subjects ON subjects.id = teacher_subjects.subject_id WHERE teacher_subjects.teacher_id = :teacher_id AND subjects.deleted_at IS NULL');
        $stmt->execute(['teacher_id' => $teacherId]);
        return $stmt->fetchAll();
    }
}
