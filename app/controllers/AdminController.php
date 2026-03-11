<?php
// app/controllers/AdminController.php

require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';

class AdminController
{
    public function dashboard(): void
    {
        $user = Auth::user();
        $stats = [
            'users' => (int)db()->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'],
            'classes' => (int)db()->query('SELECT COUNT(*) AS c FROM classes')->fetch()['c'],
            'subjects' => (int)db()->query('SELECT COUNT(*) AS c FROM subjects')->fetch()['c'],
        ];

        View::render('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'user' => $user,
            'stats' => $stats,
        ]);
    }
}
