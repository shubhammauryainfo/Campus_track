<?php
// app/controllers/AdminAssignmentsController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Teacher.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/TeacherSubject.php';

class AdminAssignmentsController
{
    public function index(): void
    {
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $assignments = TeacherSubject::all();

        View::render('admin/assignments/index', [
            'title' => 'Assign Subjects',
            'teachers' => $teachers,
            'subjects' => $subjects,
            'assignments' => $assignments,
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

        $teacherId = (int)($_POST['teacher_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);

        if ($teacherId === 0 || $subjectId === 0) {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        TeacherSubject::create($teacherId, $subjectId);
        header('Location: ' . url('/admin/assignments'));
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
            echo 'Invalid assignment id.';
            return;
        }

        TeacherSubject::delete($id);
        header('Location: ' . url('/admin/assignments'));
        exit;
    }
}


