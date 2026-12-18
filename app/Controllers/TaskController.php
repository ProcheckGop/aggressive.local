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
}
