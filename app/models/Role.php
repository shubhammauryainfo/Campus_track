<?php
// app/models/Role.php

require_once __DIR__ . '/../../config/db.php';

class Role
{
    public static function all(): array
    {
        $stmt = db()->query('SELECT id, name FROM roles ORDER BY id');
        return $stmt->fetchAll();
    }
}
