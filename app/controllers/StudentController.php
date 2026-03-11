<?php
// app/controllers/StudentController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/LeaveRequest.php';
require_once __DIR__ . '/../models/Notification.php';

class StudentController
{
    public function dashboard(): void
    {
        $user = Auth::user();
        $student = $user ? Student::findByUserId($user['id']) : null;
        $attendance = $student ? Attendance::forStudent((int)$student['id']) : [];
        $presentCount = 0;
        $absentCount = 0;
        $lateCount = 0;

        foreach ($attendance as $row) {
            if ($row['status'] === 'present') {
                $presentCount++;
            } elseif ($row['status'] === 'absent') {
                $absentCount++;
            } elseif ($row['status'] === 'late') {
                $lateCount++;
            }
        }

        View::render('student/dashboard', [
            'title' => 'Student Dashboard',
            'attendance' => array_slice($attendance, 0, 5),
            'present_count' => $presentCount,
            'absent_count' => $absentCount,
            'late_count' => $lateCount,
        ]);
    }

    public function attendance(): void
    {
        $user = Auth::user();
        $student = $user ? Student::findByUserId($user['id']) : null;
        $attendance = $student ? Attendance::forStudent((int)$student['id']) : [];

        View::render('student/attendance', [
            'title' => 'My Attendance',
            'attendance' => $attendance,
        ]);
    }

    public function leaves(): void
    {
        $user = Auth::user();
        $student = $user ? Student::findByUserId($user['id']) : null;
        $leaves = $student ? LeaveRequest::forStudent((int)$student['id']) : [];

        View::render('student/leaves', [
            'title' => 'Leave Requests',
            'leaves' => $leaves,
            'csrf' => Csrf::token(),
        ]);
    }

    public function submitLeave(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $user = Auth::user();
        $student = $user ? Student::findByUserId($user['id']) : null;
        if (!$student) {
            http_response_code(403);
            echo 'Student not found.';
            return;
        }

        $from = $_POST['from_date'] ?? '';
        $to = $_POST['to_date'] ?? '';
        $reason = trim($_POST['reason'] ?? '');

        if ($from === '' || $to === '' || $reason === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        LeaveRequest::create((int)$student['id'], [
            'from_date' => $from,
            'to_date' => $to,
            'reason' => $reason,
        ]);

        Notification::create((int)$user['id'], 'Leave Submitted', 'Your leave request has been submitted for review.');

        header('Location: ' . url('/student/leaves'));
        exit;
    }

    public function notifications(): void
    {
        $user = Auth::user();
        $notifications = $user ? Notification::forUser((int)$user['id']) : [];

        View::render('student/notifications', [
            'title' => 'Notifications',
            'notifications' => $notifications,
        ]);
    }
}


