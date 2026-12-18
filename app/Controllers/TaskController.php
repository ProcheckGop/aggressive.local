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

        // Получаем данные модели
        $users = $userModel->getAll();
        $tasks = $taskModel->getAll();

        require __DIR__  . '/../Views/tasks/index.php';
    }
}