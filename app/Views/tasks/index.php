<?php
/** @var array $users */
/** @var array $tasks */
/** @var string $searchEmail */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoList</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Дата регистрации</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= $user['created_at'] ?></td>
                </tr>
            <?php endforeach; ?> 
        </tbody>
    </table>

    <form method="GET" action="/">
        <input type="text" name="search_email" placeholder="Enter email" value="<?= htmlspecialchars($searchEmail) ?>">
        <button type="submit">Search tasks</button>
        <?php if ($searchEmail !== ''): ?>
            <a href="/">Reset</a>
        <?php endif; ?>
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Author</th>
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
                    <td><?= htmlspecialchars($task['user_name']) ?></td>
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td><?= $task['priority'] ?></td>
                    <td><?= $task['deadline'] ?></td>
                    <td><?= $task['is_completed'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>