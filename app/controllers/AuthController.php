<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: ' . url('/admin'));
            exit;
        }

        View::render('auth/login', [
            'title' => 'Login',
            'csrf' => Csrf::token(),
        ]);
    }

    public function login(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token.';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            View::render('auth/login', [
                'title' => 'Login',
                'error' => 'Invalid credentials.',
                'csrf' => Csrf::token(),
            ]);
            return;
        }

        Auth::login($user);
        $role = $user['role'] ?? '';

        if ($role === 'admin') {
            header('Location: ' . url('/admin'));
        } elseif ($role === 'teacher') {
            header('Location: ' . url('/teacher'));
        } elseif ($role === 'student') {
            header('Location: ' . url('/student'));
        } else {
            header('Location: ' . url('/'));
        }
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: ' . url('/login'));
        exit;
    }
}


