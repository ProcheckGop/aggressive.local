<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // Проверяем существование пользователя и совпадение пароля
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Incorrect email or password';
            header('Location: /login');
            exit;
        }

        // Запоминаем пользователя в сессии
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        header('Location: /');
        exit;
    }

    public function showRegister(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || strlen($password) < 4) {
            $_SESSION['error'] = 'Fill in all the fields';
            header('Location: /register');
            exit;
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $_SESSION['error'] = 'A user with this email already exists';
            header('Location: /register');
            exit;
        }

        // Создаём пользователя и сразу авторизуем его
        $userId = $userModel->create($name, $email, $password);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;

        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
