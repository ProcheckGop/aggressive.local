<?php // Единая точка входа в сайт

use App\Core\Database;

require_once __DIR__ . '/../app/Core/Database.php';

$pdo = Database::getConnection();

echo "База данных через класс Database успешно подключена!";