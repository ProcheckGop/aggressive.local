<?php

/** @var string $userName */
/** @var string $userEmail */
/** @var array $tasks */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $totalTasks */
/** @var string $filter */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoList</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <div class="layout">

        <aside class="left-panel">
            <ul>
                <li><a href="/?filter=all" class="<?= ($filter ?? 'all') === 'all' ? 'active' : '' ?>">All</a></li>
                <li><a href="/?filter=active" class="<?= ($filter ?? 'all') === 'active' ? 'active' : '' ?>">Active</a></li>
                <li><a href="/?filter=completed" class="<?= ($filter ?? 'all') === 'completed' ? 'active' : '' ?>">Completed</a></li>
            </ul>
        </aside>

        <main class="center-panel">
            <!-- Визуальная заглушка строки поиска вместо заголовка -->
            <div class="search-bar-placeholder">
                <button type="button" class="search-icon-btn" title="Search">
                    <img src="/img/Search.png" alt="Search">
                </button>
                <input type="text" class="search-input" placeholder="Search tasks...">
            </div>

            <?php if (empty($tasks)): ?>
                <p class="empty-message">You don't have any tasks yet.</p>
            <?php else: ?>
                <div class="task-list">
                    <?php foreach ($tasks as $task): ?>
                        <div class="task-card"
                            data-id="<?= $task['id'] ?>"
                            data-title="<?= htmlspecialchars($task['title']) ?>"
                            data-description="<?= htmlspecialchars($task['description'] ?? '') ?>"
                            data-priority="<?= htmlspecialchars($task['priority']) ?>"
                            data-deadline="<?= $task['deadline'] ? date('Y-m-d\TH:i', strtotime($task['deadline'])) : '' ?>"
                            data-completed="<?= $task['is_completed'] ? '1' : '0' ?>">

                            <div class="task-left">
                                <form method="POST" action="/tasks/toggle">
                                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                    <button type="submit" class="circle-btn <?= $task['is_completed'] ? 'checked' : '' ?>" title="Toggle status"></button>
                                </form>

                                <div class="task-info">
                                    <span class="task-title <?= $task['is_completed'] ? 'completed' : '' ?>">
                                        <?= htmlspecialchars($task['title']) ?>
                                    </span>
                                    <span class="task-deadline">
                                        <?= $task['deadline'] ? 'Deadline: ' . date('d.m.Y H:i', strtotime($task['deadline'])) : 'No deadline' ?>
                                    </span>

                                    <!-- Кнопки редактирования и удаления под дедлайном -->
                                    <div class="task-actions">
                                        <button type="button" class="task-action-btn" title="Edit task" onclick="openEditModal(this.closest('.task-card'))">
                                            <img src="/img/EditTask.png" alt="Edit">
                                        </button>

                                        <form method="POST" action="/tasks/delete" onsubmit="return confirm('Delete this task?')">
                                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                            <button type="submit" class="task-action-btn" title="Delete task">
                                                <img src="/img/DeleteTask.png" alt="Delete">
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>

                <?php $filterParam = ($filter ?? 'all') !== 'all' ? '&filter=' . urlencode($filter) : ''; ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?= $currentPage - 1 ?><?= $filterParam ?>" class="page-btn">← Previous 10</a>
                    <?php else: ?>
                        <span class="page-btn disabled">← Previous 10</span>
                    <?php endif; ?>

                    <span>Page <strong><?= $currentPage ?></strong> from <strong><?= $totalPages ?></strong></span>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?= $currentPage + 1 ?><?= $filterParam ?>" class="page-btn">The next 10 →</a>
                    <?php else: ?>
                        <span class="page-btn disabled">The next 10 →</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>

        <aside class="right-panel">
            <div class="settings-wrapper">
                <div class="top-icons-bar">
                    <!-- 1. Уведомления (заглушка) -->
                    <button type="button" class="icon-btn" title="Уведомления">
                        <img src="/img/Notification.png" alt="Notifications">
                    </button>

                    <!-- 2. Настройки (открывает меню с данными) -->
                    <button type="button" id="toggleSettingsBtn" class="icon-btn" title="Настройки">
                        <img src="/img/Settings.png" alt="Settings">
                    </button>

                    <!-- 3. Пользователь (заглушка) -->
                    <button type="button" class="icon-btn" title="Профиль">
                        <img src="/img/Profile.png" alt="Profile">
                    </button>

                    <!-- 4. Выход -->
                    <a href="/logout" class="icon-btn" title="Выйти из аккаунта">
                        <img src="/img/Logout.png" alt="Logout">
                    </a>
                </div>

                <!-- Выпадающее окно настроек -->
                <div id="settingsDropdown" class="settings-dropdown hidden">
                    <div>
                        <div class="user-info-name"><?= htmlspecialchars($userName) ?></div>
                        <div class="user-info-email"><?= htmlspecialchars($userEmail) ?></div>
                    </div>
                    <a href="/logout" class="btn-logout">Log out</a>
                </div>
            </div>

            <!-- Кнопка-иконка и всплывающее окно добавления задачи -->
            <div class="new-task-wrapper">
                <div id="newTaskPopup" class="new-task-popup hidden">
                    <h3>New task</h3>
                    <form method="POST" action="/tasks/create" class="new-task-form">
                        <input type="text" name="title" placeholder="Task title" required>
                        <textarea name="description" placeholder="Description (optional)"></textarea>
                        <label>Priority:
                            <select name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </label>
                        <label>Deadline:
                            <input type="datetime-local" name="deadline">
                        </label>
                        <button type="submit" class="btn-add">Add task</button>
                    </form>
                </div>

                <button type="button" id="toggleTaskPopup" class="btn-open-task-icon" title="Добавить задачу">
                    <img src="/img/AddTask.png" alt="Add task">
                </button>
            </div>
        </aside>

        <div id="editModalOverlay" class="modal-overlay hidden">
            <div class="edit-modal">
                <div class="modal-header">
                    <h3>Edit task</h3>
                    <button type="button" id="closeEditModal" class="btn-close-modal">&times;</button>
                </div>

                <form method="POST" action="/tasks/update" class="new-task-form">
                    <input type="hidden" name="id" id="editTaskId">

                    <input type="text" name="title" id="editTaskTitle" placeholder="Task title" required>
                    <textarea name="description" id="editTaskDescription" placeholder="Description (optional)"></textarea>

                    <label>Priority:
                        <select name="priority" id="editTaskPriority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </label>

                    <label>Deadline:
                        <input type="datetime-local" name="deadline" id="editTaskDeadline">
                    </label>

                    <label style="flex-direction: row; align-items: center; gap: 8px;">
                        <input type="checkbox" name="is_completed" id="editTaskCompleted">
                        Completed
                    </label>

                    <div class="edit-actions">
                        <button type="submit" class="btn-add">Save changes</button>
                        <button type="submit" form="deleteTaskForm" class="btn-delete-modal" onclick="return confirm('Delete this task?')">Delete</button>
                    </div>
                </form>

                <!-- Скрытая форма для удаления этой же задачи -->
                <form id="deleteTaskForm" method="POST" action="/tasks/delete" class="hidden">
                    <input type="hidden" name="id" id="deleteTaskId">
                </form>
            </div>
        </div>

        <script>
            const toggleBtn = document.getElementById('toggleTaskPopup');
            const taskPopup = document.getElementById('newTaskPopup');

            toggleBtn.addEventListener('click', () => {
                taskPopup.classList.toggle('hidden');
            });

            const settingsBtn = document.getElementById('toggleSettingsBtn');
            const settingsDropdown = document.getElementById('settingsDropdown');

            settingsBtn.addEventListener('click', () => {
                settingsDropdown.classList.toggle('hidden');
            });

            const editOverlay = document.getElementById('editModalOverlay');
            const closeEditBtn = document.getElementById('closeEditModal');

            function openEditModal(card) {
                const id = card.getAttribute('data-id');
                document.getElementById('editTaskId').value = id;
                document.getElementById('deleteTaskId').value = id;
                document.getElementById('editTaskTitle').value = card.getAttribute('data-title');
                document.getElementById('editTaskDescription').value = card.getAttribute('data-description');
                document.getElementById('editTaskPriority').value = card.getAttribute('data-priority');
                document.getElementById('editTaskDeadline').value = card.getAttribute('data-deadline');
                document.getElementById('editTaskCompleted').checked = card.getAttribute('data-completed') === '1';

                editOverlay.classList.remove('hidden');
            }

            closeEditBtn.addEventListener('click', () => {
                editOverlay.classList.add('hidden');
            });

            // Закрытие при клике на тёмный фон вокруг окна
            editOverlay.addEventListener('click', (e) => {
                if (e.target === editOverlay) {
                    editOverlay.classList.add('hidden');
                }
            });
        </script>
</body>

</html>