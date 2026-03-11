<?php
// app/controllers/AdminLeavesController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/LeaveRequest.php';
require_once __DIR__ . '/../models/Notification.php';

class AdminLeavesController
{
    public function index(): void
    {
        $leaves = LeaveRequest::allWithStudent();

        View::render('admin/leaves/index', [
            'title' => 'Leave Requests',
            'leaves' => $leaves,
            'csrf' => Csrf::token(),
        ]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $studentUserId = (int)($_POST['student_user_id'] ?? 0);

        if ($id === 0 || !in_array($status, ['approved', 'rejected'], true) || $studentUserId === 0) {
            http_response_code(422);
            echo 'Invalid request.';
            return;
        }

        $user = Auth::user();
        LeaveRequest::updateStatus($id, $status, (int)$user['id']);

        $title = $status === 'approved' ? 'Leave Approved' : 'Leave Rejected';
        $message = $status === 'approved' ? 'Your leave request has been approved.' : 'Your leave request has been rejected.';
        Notification::create($studentUserId, $title, $message);

        header('Location: ' . url('/admin/leaves'));
        exit;
    }
}


