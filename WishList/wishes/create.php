<?php
require '../config/database.php';
require  '../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO wishes (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->execute([getCurrentUserId(), $_POST['title'], $_POST['description']]);
    header('Location: index.php');
    exit;
}

$title = 'Добавить желание';
include '../templates/header.php';
?>

<h2>Добавить новое желание</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Название" required maxlength="255">
    <textarea name="description" placeholder="Описание" rows="5"></textarea>
    <button type="submit">Добавить</button>
    <a href="index.php">Отмена</a>
</form>

<?php include '../templates/footer.php'; ?>