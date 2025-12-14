<?php
require '../config/database.php';
require '../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM wishes WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], getCurrentUserId()]);
}

header('Location: index.php');
exit;
?>