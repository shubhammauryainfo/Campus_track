<?php
// app/controllers/AdminSubjectsController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/ClassModel.php';

class AdminSubjectsController
{
    public function index(): void
    {
        $subjects = Subject::allWithClass();

        View::render('admin/subjects/index', [
            'title' => 'Manage Subjects',
            'subjects' => $subjects,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        $classes = ClassModel::all();

        View::render('admin/subjects/create', [
            'title' => 'Create Subject',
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

        $classId = (int)($_POST['class_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');

        if ($classId === 0 || $name === '' || $code === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        Subject::create([
            'class_id' => $classId,
            'name' => $name,
            'code' => $code,
        ]);

        header('Location: ' . url('/admin/subjects'));
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $subject = $id ? Subject::find($id) : null;
        $classes = ClassModel::all();

        if (!$subject) {
            http_response_code(404);
            echo 'Subject not found.';
            return;
        }

        View::render('admin/subjects/edit', [
            'title' => 'Edit Subject',
            'subject' => $subject,
            'classes' => $classes,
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
        $classId = (int)($_POST['class_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');

        if ($id === 0 || $classId === 0 || $name === '' || $code === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        Subject::update($id, [
            'class_id' => $classId,
            'name' => $name,
            'code' => $code,
        ]);

        header('Location: ' . url('/admin/subjects'));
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
            echo 'Invalid subject id.';
            return;
        }

        Subject::delete($id);
        header('Location: ' . url('/admin/subjects'));
        exit;
    }

    public function trash(): void
    {
        $subjects = Subject::allDeleted();

        View::render('admin/subjects/trash', [
            'title' => 'Subjects Trash',
            'subjects' => $subjects,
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
            echo 'Invalid subject id.';
            return;
        }

        Subject::restore($id);
        header('Location: ' . url('/admin/subjects/trash'));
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
            echo 'Invalid subject id.';
            return;
        }

        Subject::purge($id);
        header('Location: ' . url('/admin/subjects/trash'));
        exit;
    }
}


