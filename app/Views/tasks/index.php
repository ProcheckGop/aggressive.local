<?php
/** @var string $userName */
/** @var array $tasks */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $totalTasks */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoList</title>
</head>
<body>

    <div>
        <span>You are logged in as: <strong><?= htmlspecialchars($userName) ?></strong></span>
        <a href="/logout">Log out</a>
    </div>
    <hr>

    <h2>My tasks (in total: <?= $totalTasks ?>)</h2>

    <?php if (empty($tasks)): ?>
        <p>You don't have any tasks yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Task</th>
                    <th>Priority</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= $task['id'] ?></td>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= $task['priority'] ?></td>
                        <td><?= $task['deadline'] ?></td>
                        <td><?= $task['is_completed'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div>
            <?php if ($currentPage > 1): ?>
                <a href="?page=<?= $currentPage - 1 ?>">Previous 10</a>
            <?php endif; ?>

            <span>Page <?= $currentPage ?> from <?= $totalPages ?></span>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>">The next 10</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</body>
</html>