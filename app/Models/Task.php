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

    // Получить задачи вместе с именем пользователем
    public function getAll(): array
    {
        $sql = "select tasks.*, users.name as user_name
                from tasks
                join users on tasks.user_id = users.id
                order by tasks.id asc";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getByUserEmail(string $email): array
    {
        $sql = "select tasks.*, users.name as user_name
            from tasks
            join users on tasks.user_id = users.id
            where users.email ilike :email
            order by tasks.id asc";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => '%' . $email . '%']);

        return $stmt->fetchAll();
    }
}