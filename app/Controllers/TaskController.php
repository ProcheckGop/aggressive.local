<?php
namespace App\Controllers;

use App\Models\Task;
use App\Models\User;

class TaskController
{
    public function index(): void
    {
        $userModel = new User();
        $taskModel = new Task();

        $users = $userModel->getAll();

        // Получаем email
        $searchEmail = trim($_GET['search_email'] ?? '');
        if ($searchEmail !== '') {
            $tasks = $taskModel->getByUserEmail($searchEmail);
        } else {
            $tasks = $taskModel->getAll();
        }

        require __DIR__  . '/../Views/tasks/index.php';
    }
}