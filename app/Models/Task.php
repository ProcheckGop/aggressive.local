<?php // Вся работа с таблицей tasks
namespace App\Models;

use App\Core\Database;
use PDO;

class Task
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Получить 10 задач конкретного пользователя
    public function getPaginatedByUser(int $userId, int $limit, int $offset): array
    {
        $sql = "select * from tasks 
                where user_id = :user_id 
                order by id ASC 
                limit :limit offset :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Посчитать общее количество задач этого пользователя
    public function countByUser(int $userId): int
    {
        $stmt = $this->db->prepare("select count(*) from tasks where user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);

        return (int)$stmt->fetchColumn();
    }
}