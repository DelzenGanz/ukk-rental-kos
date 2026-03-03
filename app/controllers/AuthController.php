<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function register(): void
    {
        global $dbConfig;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User($dbConfig);

            // Validation
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $phone = trim($_POST['phone'] ?? '');

            $errors = [];

            if (empty($name)) {
                $errors[] = 'Nama harus diisi';
            }

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email tidak valid';
            }

            if ($userModel->emailExists($email)) {
                $errors[] = 'Email sudah terdaftar';
            }

            if (empty($password) || strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Konfirmasi password tidak cocok';
            }

            if (empty($errors)) {
                $userId = $userModel->register([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'phone' => $phone,
                ]);

                if ($userId) {
                    // Auto login after registration
                    $_SESSION['user'] = [
                        'id' => $userId,
                        'name' => $name,
                        'email' => $email,
                    ];

                    // Redirect to intended page or homepage
                    $redirect = $_SESSION['intended_url'] ?? '?url=home/index';
                    unset($_SESSION['intended_url']);
                    header('Location: ' . $redirect);
                    exit;
                } else {
                    $errors[] = 'Gagal mendaftar. Silakan coba lagi.';
                }
            }

            $this->view('auth/register', [
                'pageTitle' => 'Daftar',
                'errors' => $errors,
                'old' => $_POST,
            ]);
            return;
        }

        // GET request - show form
        $this->view('auth/register', [
            'pageTitle' => 'Daftar',
        ]);
    }

    public function login(): void
    {
        global $dbConfig;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User($dbConfig);

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $errors = [];

            if (empty($email) || empty($password)) {
                $errors[] = 'Email dan password harus diisi';
            }

            if (empty($errors)) {
                $user = $userModel->findByEmail($email);

                if ($user && $userModel->verifyPassword($password, $user['password'])) {
                    // Login successful
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                    ];

                    // Redirect to intended page or homepage
                    $redirect = $_SESSION['intended_url'] ?? '?url=home/index';
                    unset($_SESSION['intended_url']);
                    header('Location: ' . $redirect);
                    exit;
                } else {
                    $errors[] = 'Email atau password salah';
                }
            }

            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'errors' => $errors,
                'email' => $email,
            ]);
            return;
        }

        // GET request - show form
        $this->view('auth/login', [
            'pageTitle' => 'Login',
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        header('Location: ?url=home/index');
        exit;
    }

    public static function requireAuth(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function redirectToLogin(string $intendedUrl = ''): void
    {
        if (!empty($intendedUrl)) {
            $_SESSION['intended_url'] = $intendedUrl;
        }
        header('Location: ?url=auth/login');
        exit;
    }
}
