<?php
// app/controllers/HomeController.php

require_once __DIR__ . '/../core/View.php';

class HomeController
{
    public function index(): void
    {
        View::render('home', [
            'title' => 'Campus Track',
        ]);
    }

    public function dbCheck(): void
    {
        require_once __DIR__ . '/../../config/db.php';

        try {
            $row = db()->query('SELECT DATABASE() AS db_name')->fetch();
            header('Content-Type: application/json');
            echo json_encode([
                'ok' => true,
                'database' => $row['db_name'] ?? null,
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'ok' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }

}
