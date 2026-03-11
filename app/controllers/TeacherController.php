<?php
// app/controllers/TeacherController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Teacher.php';
require_once __DIR__ . '/../models/TeacherSubject.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/Attendance.php';

class TeacherController
{
    public function dashboard(): void
    {
        $user = Auth::user();
        $teacher = $user ? Teacher::findByUserId($user['id']) : null;
        $subjects = $teacher ? TeacherSubject::subjectsForTeacher((int)$teacher['id']) : [];
        $subjectCount = count($subjects);
        $today = date('Y-m-d');
        $attendanceToday = 0;

        if ($teacher) {
            $stmt = db()->prepare('SELECT COUNT(*) AS c FROM attendance WHERE marked_by = :user_id AND attendance_date = :attendance_date');
            $stmt->execute([
                'user_id' => (int)$user['id'],
                'attendance_date' => $today,
            ]);
            $attendanceToday = (int)$stmt->fetch()['c'];
        }

        View::render('teacher/dashboard', [
            'title' => 'Teacher Dashboard',
            'subjects' => $subjects,
            'subject_count' => $subjectCount,
            'attendance_today' => $attendanceToday,
        ]);
    }

    public function reports(): void
    {
        $user = Auth::user();
        $teacher = $user ? Teacher::findByUserId($user['id']) : null;
        $subjects = $teacher ? TeacherSubject::subjectsForTeacher((int)$teacher['id']) : [];

        $subjectId = (int)($_GET['subject_id'] ?? 0);
        $summary = [];
        if ($subjectId > 0) {
            $summary = Attendance::summaryBySubject($subjectId);
        }

        View::render('teacher/reports', [
            'title' => 'Attendance Reports',
            'subjects' => $subjects,
            'summary' => $summary,
            'subject_id' => $subjectId,
        ]);
    }
}
