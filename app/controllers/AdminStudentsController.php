<?php
// app/controllers/AdminStudentsController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/ClassModel.php';

class AdminStudentsController
{
    public function index(): void
    {
        $students = Student::all();

        View::render('admin/students/index', [
            'title' => 'Manage Students',
            'students' => $students,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        $users = Student::availableUsers();
        $classes = ClassModel::all();

        View::render('admin/students/create', [
            'title' => 'Add Student',
            'users' => $users,
            'classes' => $classes,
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
        $classId = (int)($_POST['class_id'] ?? 0);
        $roll = trim($_POST['roll_number'] ?? '');
        $guardianName = trim($_POST['guardian_name'] ?? '');
        $guardianContact = trim($_POST['guardian_contact'] ?? '');

        if ($userId === 0 || $classId === 0) {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        Student::create([
            'user_id' => $userId,
            'class_id' => $classId,
            'roll_number' => $roll,
            'guardian_name' => $guardianName,
            'guardian_contact' => $guardianContact,
        ]);

        header('Location: ' . url('/admin/students'));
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
            echo 'Invalid student id.';
            return;
        }

        Student::delete($id);
        header('Location: ' . url('/admin/students'));
        exit;
    }

    public function trash(): void
    {
        $students = Student::allDeleted();

        View::render('admin/students/trash', [
            'title' => 'Students Trash',
            'students' => $students,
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
            echo 'Invalid student id.';
            return;
        }

        Student::restore($id);
        header('Location: ' . url('/admin/students/trash'));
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
            echo 'Invalid student id.';
            return;
        }

        Student::purge($id);
        header('Location: ' . url('/admin/students/trash'));
        exit;
    }
}


