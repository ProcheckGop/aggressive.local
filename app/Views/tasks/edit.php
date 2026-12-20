<?php

/** @var array $task */ ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit task</title>
</head>

<body>

    <h2>Edit task #<?= $task['id'] ?></h2>

    <form method="POST" action="/tasks/update">
        <input type="hidden" name="id" value="<?= $task['id'] ?>">

        <div>
            <label>Title:<br>
                <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
            </label>
        </div>

        <div>
            <label>Description:<br>
                <textarea name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
            </label>
        </div>

        <div>
            <label>Priority:
                <select name="priority">
                    <option value="low" <?= $task['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
                    <option value="medium" <?= $task['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="high" <?= $task['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                </select>
            </label>
        </div>

        <div>
            <label>Deadline:
                <input type="datetime-local" name="deadline" value="<?= $task['deadline'] ? date('Y-m-d\TH:i', strtotime($task['deadline'])) : '' ?>">
            </label>
        </div>

        <div>
            <label>
                <input type="checkbox" name="is_completed" <?= $task['is_completed'] ? 'checked' : '' ?>>
                Completed
            </label>
        </div>

        <button type="submit">Save changes</button>
        <a href="/">Cancel</a>
    </form>

</body>

</html>