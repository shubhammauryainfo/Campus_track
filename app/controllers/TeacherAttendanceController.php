<?php
// app/controllers/TeacherAttendanceController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Teacher.php';
require_once __DIR__ . '/../models/TeacherSubject.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Attendance.php';

class TeacherAttendanceController
{
    public function index(): void
    {
        $user = Auth::user();
        $teacher = $user ? Teacher::findByUserId($user['id']) : null;
        $subjects = $teacher ? TeacherSubject::subjectsForTeacher((int)$teacher['id']) : [];

        View::render('teacher/attendance/index', [
            'title' => 'Take Attendance',
            'subjects' => $subjects,
            'csrf' => Csrf::token(),
        ]);
    }

    public function load(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $date = $_POST['attendance_date'] ?? date('Y-m-d');

        $user = Auth::user();
        $teacher = $user ? Teacher::findByUserId($user['id']) : null;
        $subjects = $teacher ? TeacherSubject::subjectsForTeacher((int)$teacher['id']) : [];
        $allowedSubjectIds = array_map(fn ($s) => (int)$s['id'], $subjects);

        if ($subjectId === 0 || !in_array($subjectId, $allowedSubjectIds, true)) {
            http_response_code(403);
            echo 'Subject not allowed.';
            return;
        }

        $subject = Subject::find($subjectId);
        if (!$subject) {
            http_response_code(404);
            echo 'Subject not found.';
            return;
        }

        $students = Student::allByClass((int)$subject['class_id']);
        $existing = Attendance::forSubjectDate($subjectId, $date);
        $existingByStudent = [];
        foreach ($existing as $row) {
            $existingByStudent[(int)$row['student_id']] = [
                'status' => $row['status'],
                'reason' => $row['reason'],
            ];
        }

        View::render('teacher/attendance/form', [
            'title' => 'Mark Attendance',
            'subject' => $subject,
            'date' => $date,
            'students' => $students,
            'existing' => $existingByStudent,
            'csrf' => Csrf::token(),
        ]);
    }

    public function save(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $date = $_POST['attendance_date'] ?? date('Y-m-d');
        $statuses = $_POST['status'] ?? [];
        $reasons = $_POST['reason'] ?? [];

        $user = Auth::user();
        $teacher = $user ? Teacher::findByUserId($user['id']) : null;
        if (!$teacher) {
            http_response_code(403);
            echo 'Teacher not found.';
            return;
        }

        $rows = [];
        foreach ($statuses as $studentId => $status) {
            $rows[] = [
                'student_id' => (int)$studentId,
                'status' => $status,
                'reason' => $reasons[$studentId] ?? null,
            ];
        }

        Attendance::saveBatch($subjectId, $date, (int)$user['id'], $rows);

        header('Location: ' . url('/teacher/attendance'));
        exit;
    }
}


