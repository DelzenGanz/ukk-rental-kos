<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/// Front controller
session_start();

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/App.php';

use App\Core\App;

// echo 'TEST SEBELUM APP<br>'; // baris cek

$app = new App();