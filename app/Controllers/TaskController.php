<?php
namespace App\Controllers;

use App\Models\Task;

class TaskController
{
    public function index(): void
    {
        // Защита страницы: если не авторизован — отправляем на вход
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $userName = $_SESSION['user_name'];

        $taskModel = new Task();
        $limit = 10;
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($currentPage - 1) * $limit;

        $tasks = $taskModel->getPaginatedByUser($userId, $limit, $offset);
        $totalTasks = $taskModel->countByUser($userId);
        $totalPages = max(1, (int)ceil($totalTasks / $limit));

        require __DIR__ . '/../Views/tasks/index.php';
    }

    public function store(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '');
        $priority = trim($_POST['priority'] ?? '');

        // Проверяем, что заголовок не пустой и приоритет допустимый
        $allowedPriorities = ['low', 'medium', 'high'];
        if ($title !== '' && in_array($priority, $allowedPriorities, true)) {
            $taskModel = new Task();
            $taskModel->create($userId, $title, $description, $deadline, $priority);
        }

        header('Location: /');
        exit;   
    }
}
