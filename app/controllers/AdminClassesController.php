<?php
// app/controllers/AdminClassesController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/ClassModel.php';

class AdminClassesController
{
    public function index(): void
    {
        $classes = ClassModel::all();

        View::render('admin/classes/index', [
            'title' => 'Manage Classes',
            'classes' => $classes,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        View::render('admin/classes/create', [
            'title' => 'Create Class',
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

        $name = trim($_POST['name'] ?? '');
        $section = trim($_POST['section'] ?? '');
        $academicYear = trim($_POST['academic_year'] ?? '');

        if ($name === '' || $academicYear === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        ClassModel::create([
            'name' => $name,
            'section' => $section,
            'academic_year' => $academicYear,
        ]);

        header('Location: ' . url('/admin/classes'));
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $class = $id ? ClassModel::find($id) : null;

        if (!$class) {
            http_response_code(404);
            echo 'Class not found.';
            return;
        }

        View::render('admin/classes/edit', [
            'title' => 'Edit Class',
            'class' => $class,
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
        $name = trim($_POST['name'] ?? '');
        $section = trim($_POST['section'] ?? '');
        $academicYear = trim($_POST['academic_year'] ?? '');

        if ($id === 0 || $name === '' || $academicYear === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        ClassModel::update($id, [
            'name' => $name,
            'section' => $section,
            'academic_year' => $academicYear,
        ]);

        header('Location: ' . url('/admin/classes'));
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
            echo 'Invalid class id.';
            return;
        }

        ClassModel::delete($id);
        header('Location: ' . url('/admin/classes'));
        exit;
    }

    public function trash(): void
    {
        $classes = ClassModel::allDeleted();

        View::render('admin/classes/trash', [
            'title' => 'Classes Trash',
            'classes' => $classes,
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
            echo 'Invalid class id.';
            return;
        }

        ClassModel::restore($id);
        header('Location: ' . url('/admin/classes/trash'));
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
            echo 'Invalid class id.';
            return;
        }

        ClassModel::purge($id);
        header('Location: ' . url('/admin/classes/trash'));
        exit;
    }
}


