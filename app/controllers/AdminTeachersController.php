<?php
// app/controllers/AdminTeachersController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Teacher.php';

class AdminTeachersController
{
    public function index(): void
    {
        $teachers = Teacher::all();

        View::render('admin/teachers/index', [
            'title' => 'Manage Teachers',
            'teachers' => $teachers,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        $users = Teacher::availableUsers();

        View::render('admin/teachers/create', [
            'title' => 'Add Teacher',
            'users' => $users,
            'csrf' => Csrf::token(),
        ]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $employeeId = trim($_POST['employee_id'] ?? '');
        $department = trim($_POST['department'] ?? '');

        if ($userId === 0) {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        Teacher::create([
            'user_id' => $userId,
            'employee_id' => $employeeId,
            'department' => $department,
        ]);

        header('Location: ' . url('/admin/teachers'));
        exit;
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id === 0) {
            http_response_code(422);
            echo 'Invalid teacher id.';
            return;
        }

        Teacher::delete($id);
        header('Location: ' . url('/admin/teachers'));
        exit;
    }

    public function trash(): void
    {
        $teachers = Teacher::allDeleted();

        View::render('admin/teachers/trash', [
            'title' => 'Teachers Trash',
            'teachers' => $teachers,
            'csrf' => Csrf::token(),
        ]);
    }

    public function restore(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id === 0) {
            http_response_code(422);
            echo 'Invalid teacher id.';
            return;
        }

        Teacher::restore($id);
        header('Location: ' . url('/admin/teachers/trash'));
        exit;
    }

    public function purge(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id === 0) {
            http_response_code(422);
            echo 'Invalid teacher id.';
            return;
        }

        Teacher::purge($id);
        header('Location: ' . url('/admin/teachers/trash'));
        exit;
    }
}


