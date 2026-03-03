<?php

// Base URL (sesuaikan dengan folder di XAMPP/Laragon)
$baseUrl = 'http://localhost/ukk-rental-kos/';

// Konfigurasi database
$dbConfig = [
    'host' => 'localhost',
    'name' => 'ukk_rental_kos',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
];

// Autoloader sederhana untuk namespace App
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

