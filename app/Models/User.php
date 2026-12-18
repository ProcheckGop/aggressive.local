<?php // Вся работа с таблицей users
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Получить всех пользователей
    public function getAll(): array
    {
        $sql = "select * from users";
        $stmt = $this->db->query($sql);
        
        return $stmt->fetchAll();
    }
}