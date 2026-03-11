<?php
// app/controllers/AdminUsersController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Role.php';

class AdminUsersController
{
    public function index(): void
    {
        $users = User::allWithRole();

        View::render('admin/users/index', [
            'title' => 'Manage Users',
            'users' => $users,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        $roles = Role::all();

        View::render('admin/users/create', [
            'title' => 'Create User',
            'roles' => $roles,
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
        $email = trim($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 0);
        $password = $_POST['password'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if ($name === '' || $email === '' || $roleId === 0 || $password === '') {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        User::create([
            'role_id' => $roleId,
            'name' => $name,
            'email' => $email,
            'password_hash' => $hash,
            'status' => $status,
        ]);

        header('Location: ' . url('/admin/users'));
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $user = $id ? User::find($id) : null;
        $roles = Role::all();

        if (!$user) {
            http_response_code(404);
            echo 'User not found.';
            return;
        }

        View::render('admin/users/edit', [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => $roles,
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
        $email = trim($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        $password = $_POST['password'] ?? '';

        if ($id === 0 || $name === '' || $email === '' || $roleId === 0) {
            http_response_code(422);
            echo 'Missing required fields.';
            return;
        }

        User::update($id, [
            'role_id' => $roleId,
            'name' => $name,
            'email' => $email,
            'status' => $status,
        ]);

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            User::updatePassword($id, $hash);
        }

        header('Location: ' . url('/admin/users'));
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
            echo 'Invalid user id.';
            return;
        }

        User::delete($id);
        header('Location: ' . url('/admin/users'));
        exit;
    }

    public function trash(): void
    {
        $users = User::allDeleted();

        View::render('admin/users/trash', [
            'title' => 'Users Trash',
            'users' => $users,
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
            echo 'Invalid user id.';
            return;
        }

        User::restore($id);
        header('Location: ' . url('/admin/users/trash'));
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
            echo 'Invalid user id.';
            return;
        }

        User::purge($id);
        header('Location: ' . url('/admin/users/trash'));
        exit;
    }
}


