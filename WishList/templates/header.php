<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $title ?? 'WishList'; ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <nav>
    <a href="index.php">Главная</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/wishes/index.php">Мои желания</a>
        <a href="/wishes/create.php">Добавить желание</a>
        <a href="/logout.php">Выйти (<?php echo $_SESSION['username'] ?? 'Пользователь'; ?>)</a>
    <?php else: ?>
        <a href="/login.php">Войти</a>
        <a href="/register.php">Регистрация</a>
    <?php endif; ?>
    </nav>
    <div class="container"></div>