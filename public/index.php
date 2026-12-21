<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\TaskController;

$router = new Router();

// Маршруты авторизации
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Главная страница и действия с задачами
$router->get('/', [TaskController::class, 'index']);
$router->post('/tasks/create', [TaskController::class, 'store']);
$router->get('/tasks/edit', [TaskController::class, 'edit']);
$router->post('/tasks/update', [TaskController::class, 'update']);
$router->post('/tasks/delete', [TaskController::class, 'delete']);

$router->post('/tasks/toggle', [TaskController::class, 'toggle']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
