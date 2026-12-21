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

    // Получить 10 задач конкретного пользователя с учётом статуса и поиска (с опечатками)
    public function getPaginatedByUser(int $userId, int $limit, int $offset, string $filter = 'all', string $search = ''): array
    {
        $sql = "select * from tasks 
                where user_id = :user_id";

        if ($filter === 'active') {
            $sql .= " and is_completed = false";
        } elseif ($filter === 'completed') {
            $sql .= " and is_completed = true";
        }

        if ($search !== '') {
            $sql .= " and (title ilike :search_like or (length(:search_raw) >= 3 and word_similarity(lower(:search_raw), lower(title)) >= 0.45))";
            $sql .= " order by (title ilike :search_like) desc, word_similarity(lower(:search_raw), lower(title)) desc, id desc";
        } else {
            $sql .= " order by id desc";
        }

        $sql .= " limit :limit offset :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        if ($search !== '') {
            $stmt->bindValue(':search_like', '%' . $search . '%', PDO::PARAM_STR);
            $stmt->bindValue(':search_raw', $search, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Посчитать общее количество задач пользователя с учётом статуса и поиска
    public function countByUser(int $userId, string $filter = 'all', string $search = ''): int
    {
        $sql = "select count(*) from tasks where user_id = :user_id";

        if ($filter === 'active') {
            $sql .= " and is_completed = false";
        } elseif ($filter === 'completed') {
            $sql .= " and is_completed = true";
        }

        if ($search !== '') {
            $sql .= " and (title ilike :search_like or (length(:search_raw) >= 3 and word_similarity(lower(:search_raw), lower(title)) >= 0.45))";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        if ($search !== '') {
            $stmt->bindValue(':search_like', '%' . $search . '%', PDO::PARAM_STR);
            $stmt->bindValue(':search_raw', $search, PDO::PARAM_STR);
        }

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }

    // Создать новую задачу
    public function create(int $userId, string $title, ?string $description, ?string $deadline, string $priority): void
    {
        $sql = "insert into tasks (user_id, title, description, deadline, priority)
                values (:user_id, :title, :description, :deadline, :priority)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'description' => ($description !== '' && $description !== null) ? $description : null,
            'deadline' => ($deadline !== '' && $deadline !== null) ? $deadline : null,
            'priority' => $priority,
        ]);
    }

    // Получить одну конкретную задачу текущего пользователя
    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $sql = "select * from tasks 
                where id = :id and user_id = :user_id limit 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        $task = $stmt->fetch();

        return $task ?: null;
    }

    // Обновить данные задачи
    public function update(int $id, int $userId, string $title, ?string $description, ?string $deadline, string $priority, bool $isCompleted): void
    {
        $sql = "update tasks 
                set title = :title, 
                    description = :description, 
                    deadline = :deadline, 
                    priority = :priority, 
                    is_completed = :is_completed 
                where id = :id and user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description !== '' ? $description : null);
        $stmt->bindValue(':deadline', $deadline !== '' ? $deadline : null);
        $stmt->bindValue(':priority', $priority);
        $stmt->bindValue(':is_completed', $isCompleted, PDO::PARAM_BOOL);
        $stmt->execute();
    }

    // Удалить задачу текущего пользователя
    public function delete(int $id, int $userId): void
    {
        $sql = "delete from tasks
                where id = :id and user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    // Переключить статус выполнения задачи (true <-> false)
    public function toggleComplete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare("update tasks set is_completed = not is_completed where id = :id and user_id = :user_id");
        $stmt->execute([
            'id'      => $id,
            'user_id' => $userId,
        ]);
    }

}
