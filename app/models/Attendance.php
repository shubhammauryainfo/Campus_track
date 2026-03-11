<?php
// app/models/Attendance.php

require_once __DIR__ . '/../../config/db.php';

class Attendance
{
    public static function saveBatch(int $subjectId, string $date, int $markedBy, array $rows): void
    {
        $delete = db()->prepare('DELETE FROM attendance WHERE subject_id = :subject_id AND attendance_date = :attendance_date');
        $delete->execute([
            'subject_id' => $subjectId,
            'attendance_date' => $date,
        ]);

        $stmt = db()->prepare('INSERT INTO attendance (student_id, subject_id, attendance_date, status, marked_by, reason) VALUES (:student_id, :subject_id, :attendance_date, :status, :marked_by, :reason)');
        foreach ($rows as $row) {
            $stmt->execute([
                'student_id' => $row['student_id'],
                'subject_id' => $subjectId,
                'attendance_date' => $date,
                'status' => $row['status'],
                'marked_by' => $markedBy,
                'reason' => $row['reason'],
            ]);
        }
    }

    public static function summaryBySubject(int $subjectId): array
    {
        $stmt = db()->prepare('SELECT attendance_date, COUNT(*) AS total, SUM(status = "present") AS present_count, SUM(status = "absent") AS absent_count, SUM(status = "late") AS late_count FROM attendance WHERE subject_id = :subject_id GROUP BY attendance_date ORDER BY attendance_date DESC');
        $stmt->execute(['subject_id' => $subjectId]);
        return $stmt->fetchAll();
    }

    public static function forStudent(int $studentId): array
    {
        $stmt = db()->prepare('SELECT attendance.attendance_date, attendance.status, subjects.name AS subject_name FROM attendance JOIN subjects ON subjects.id = attendance.subject_id WHERE attendance.student_id = :student_id ORDER BY attendance.attendance_date DESC');
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public static function forSubjectDate(int $subjectId, string $date): array
    {
        $stmt = db()->prepare('SELECT student_id, status, reason FROM attendance WHERE subject_id = :subject_id AND attendance_date = :attendance_date');
        $stmt->execute([
            'subject_id' => $subjectId,
            'attendance_date' => $date,
        ]);
        return $stmt->fetchAll();
    }
}
