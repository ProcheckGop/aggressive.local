<?php

/** @var string $userName */
/** @var string $userEmail */
/** @var array $tasks */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $totalTasks */
/** @var string $filter */
/** @var string $search */

$currentFilter = $filter ?? 'all';
$currentSearch = $search ?? '';
$searchQueryPart = $currentSearch !== '' ? '&search=' . urlencode($currentSearch) : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoList</title>
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/pageTasksStyle.css">
</head>

<body>

    <div class="layout">

        <aside class="left-panel">
            <ul>
                <li><a href="/?filter=all<?= $searchQueryPart ?>" data-filter="all" class="filter-link <?= $currentFilter === 'all' ? 'active' : '' ?>">All tasks</a></li>
                <li><a href="/?filter=active<?= $searchQueryPart ?>" data-filter="active" class="filter-link <?= $currentFilter === 'active' ? 'active' : '' ?>">Active tasks</a></li>
                <li><a href="/?filter=completed<?= $searchQueryPart ?>" data-filter="completed" class="filter-link <?= $currentFilter === 'completed' ? 'active' : '' ?>">Completed tasks</a></li>
            </ul>
        </aside>

        <main class="center-panel">
            <!-- Строка живого поиска -->
            <form method="GET" action="/" class="search-bar-placeholder" id="searchForm">
                <input type="hidden" name="filter" id="searchFilterInput" value="<?= htmlspecialchars($currentFilter) ?>">
                <button type="submit" class="search-icon-btn" title="Search">
                    <img src="/img/Search.png" alt="Search">
                </button>
                <input type="text" name="search" id="searchInput" class="search-input" placeholder="Search tasks..." autocomplete="off" value="<?= htmlspecialchars($currentSearch) ?>">
                <button type="button" id="clearSearchBtn" class="search-clear-btn <?= $currentSearch === '' ? 'hidden' : '' ?>" title="Clear search">
                    <img src="/img/ReloadFilter.png" alt="Clear search">
                </button>
            </form>

            <!-- Контейнер результатов (обновляется при вводе символов) -->
            <div id="tasksContainer" class="tasks-container">
                <?php if (empty($tasks)): ?>
                    <p class="empty-message">
                        <?= $currentSearch !== '' ? 'No tasks found for your search.' : "You don't have any tasks yet." ?>
                    </p>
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

                    <?php
                    $paginationParams = '';
                    if ($currentFilter !== 'all') {
                        $paginationParams .= '&filter=' . urlencode($currentFilter);
                    }
                    if ($currentSearch !== '') {
                        $paginationParams .= '&search=' . urlencode($currentSearch);
                    }
                    ?>
                    <div class="pagination">
                        <?php if ($currentPage > 1): ?>
                            <a href="?page=<?= $currentPage - 1 ?><?= $paginationParams ?>" class="page-btn">← Previous 10</a>
                        <?php else: ?>
                            <span class="page-btn disabled">← Previous 10</span>
                        <?php endif; ?>

                        <span>Page <strong><?= $currentPage ?></strong> from <strong><?= $totalPages ?></strong></span>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="?page=<?= $currentPage + 1 ?><?= $paginationParams ?>" class="page-btn">The next 10 →</a>
                        <?php else: ?>
                            <span class="page-btn disabled">The next 10 →</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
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
                    <span>Add task</span>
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

        // Живой поиск по мере ввода символов с сохранением фильтра статуса
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const searchFilterInput = document.getElementById('searchFilterInput');
        const tasksContainer = document.getElementById('tasksContainer');
        const filterLinks = document.querySelectorAll('.filter-link');

        let searchAbortController = null;

        function updateFilterLinks(searchValue) {
            const encodedSearch = encodeURIComponent(searchValue.trim());
            filterLinks.forEach(link => {
                const filterType = link.getAttribute('data-filter');
                link.href = encodedSearch ?
                    `/?filter=${filterType}&search=${encodedSearch}` :
                    `/?filter=${filterType}`;
            });
        }

        async function performLiveSearch(query) {
            const trimmed = query.trim();
            const activeFilter = searchFilterInput.value || 'all';

            if (query.length > 0) {
                clearSearchBtn.classList.remove('hidden');
            } else {
                clearSearchBtn.classList.add('hidden');
            }

            updateFilterLinks(trimmed);

            const params = new URLSearchParams();
            if (activeFilter !== 'all') {
                params.set('filter', activeFilter);
            }
            if (trimmed !== '') {
                params.set('search', trimmed);
            }

            const newUrl = params.toString() ? `/?${params.toString()}` : '/';
            window.history.replaceState({}, '', newUrl);

            if (searchAbortController) {
                searchAbortController.abort();
            }
            searchAbortController = new AbortController();

            try {
                const response = await fetch(newUrl, {
                    signal: searchAbortController.signal
                });
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('tasksContainer');
                if (newContainer) {
                    tasksContainer.innerHTML = newContainer.innerHTML;
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        searchInput.addEventListener('input', (e) => {
            performLiveSearch(e.target.value);
        });

        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            performLiveSearch('');
            searchInput.focus();
        });
    </script>
</body>

</html>