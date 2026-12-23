<?php

/** @var ?string $error */ ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration — ToDoList</title>
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/pageAuthStyle.css">
</head>

<body>

    <div class="auth-card">
        <div class="auth-header">
            <h2>Create an account</h2>
            <p class="auth-subtitle">Sign up to start organizing your tasks</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/register" class="auth-form">
            <div class="form-group">
                <label for="name">Your name</label>
                <input type="text" id="name" name="name" class="auth-input" placeholder="Ivan Petrov" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="auth-input" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="auth-input" placeholder="At least 4 characters" minlength="4" required>
            </div>

            <button type="submit" class="btn-primary btn-submit">Create an account</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="/login">Log in</a>
        </div>
    </div>

</body>

</html>
