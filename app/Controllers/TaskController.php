<?php

namespace App\Controllers;

use App\Models\Task;

class TaskController
{
        public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $userName = $_SESSION['user_name'];
        $userEmail = $_SESSION['user_email'] ?? '';

        $allowedFilters = ['all', 'active', 'completed'];
        $filter = $_GET['filter'] ?? 'all';
        if (!in_array($filter, $allowedFilters, true)) {
            $filter = 'all';
        }

        $search = trim($_GET['search'] ?? '');

        $taskModel = new Task();
        $limit = 10;
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($currentPage - 1) * $limit;

        $tasks = $taskModel->getPaginatedByUser($userId, $limit, $offset, $filter, $search);
        $totalTasks = $taskModel->countByUser($userId, $filter, $search);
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

    public function edit(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_GET['id'] ?? 0);

        $taskModel = new Task();
        $task = $taskModel->findByIdAndUser($taskId, $userId);

        // Если задача не найдена или принадлежит другому пользователю
        if (!$task) {
            header('Location: /');
            exit;
        }

        require __DIR__ . '/../Views/tasks/edit.php';
    }

    public function update(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '');
        $priority = $_POST['priority'] ?? 'medium';
        $isCompleted = isset($_POST['is_completed']);

        $allowedPriorities = ['low', 'medium', 'high'];
        if ($taskId > 0 && $title !== '' && in_array($priority, $allowedPriorities, true)) {
            $taskModel = new Task();
            $taskModel->update($taskId, $userId, $title, $description, $deadline, $priority, $isCompleted);
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }

    public function delete(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_POST['id'] ?? 0);

        if ($taskId > 0) {
            $taskModel = new Task();
            $taskModel->delete($taskId, $userId);
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }

    public function toggle(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_POST['id'] ?? 0);

        if ($taskId > 0) {
            $taskModel = new Task();
            $taskModel->toggleComplete($taskId, $userId);
        }

        // Возвращаем на ту же страницу, откуда нажали кружок
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }
}
