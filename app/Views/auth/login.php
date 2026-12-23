<?php

/** @var ?string $error */ ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — ToDoList</title>
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/pageAuthStyle.css">
</head>

<body>

    <div class="auth-card">
        <div class="auth-header">
            <h2>Welcome back</h2>
            <p class="auth-subtitle">Log in to manage your tasks</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="auth-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="auth-input" placeholder="you@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="auth-input" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-primary btn-submit">Log in</button>
        </form>

        <div class="auth-footer">
            No account? <a href="/register">Register</a>
        </div>
    </div>

</body>

</html>
