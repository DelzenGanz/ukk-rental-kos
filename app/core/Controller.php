<?php

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        global $baseUrl;
        extract($data);
        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layouts/main.php';
    }
}
