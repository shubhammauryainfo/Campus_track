<?php
// app/models/LeaveRequest.php

require_once __DIR__ . '/../../config/db.php';

class LeaveRequest
{
    public static function forStudent(int $studentId): array
    {
        $stmt = db()->prepare('SELECT id, from_date, to_date, reason, status, reviewed_at FROM leave_requests WHERE student_id = :student_id ORDER BY id DESC');
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public static function create(int $studentId, array $data): void
    {
        $stmt = db()->prepare('INSERT INTO leave_requests (student_id, from_date, to_date, reason, status) VALUES (:student_id, :from_date, :to_date, :reason, "pending")');
        $stmt->execute([
            'student_id' => $studentId,
            'from_date' => $data['from_date'],
            'to_date' => $data['to_date'],
            'reason' => $data['reason'],
        ]);
    }

    public static function allWithStudent(): array
    {
        $stmt = db()->query('SELECT leave_requests.id, leave_requests.from_date, leave_requests.to_date, leave_requests.reason, leave_requests.status, leave_requests.reviewed_at, students.id AS student_id, users.id AS user_id, users.name AS student_name, users.email AS student_email FROM leave_requests JOIN students ON students.id = leave_requests.student_id JOIN users ON users.id = students.user_id ORDER BY leave_requests.id DESC');
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status, int $reviewedBy): void
    {
        $stmt = db()->prepare('UPDATE leave_requests SET status = :status, reviewed_by = :reviewed_by, reviewed_at = NOW() WHERE id = :id');
        $stmt->execute([
            'status' => $status,
            'reviewed_by' => $reviewedBy,
            'id' => $id,
        ]);
    }
}
