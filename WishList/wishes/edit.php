<?php
require '../config/database.php';
require '../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM wishes WHERE id = ? AND user_id = ?");
$stmt->execute([$_GET['id'], getCurrentUserId()]);
$wish = $stmt->fetch();

if (!$wish) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE wishes SET title = ?, description = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['title'], $_POST['description'], $wish['id'], getCurrentUserId()]);
    header('Location: index.php');
    exit;
}

$title = 'Редактирование желания';
include '../templates/header.php';
?>

<h2>Редактировать желание</h2>
<form method="POST">
    <input type="text" name="title" value="<?php echo htmlspecialchars($wish['title']); ?>" required maxlength="255">
    <textarea name="description" rows="5"><?php echo htmlspecialchars($wish['description']); ?></textarea>
    <button type="submit">Сохранить</button>
    <a href="index.php">Отмена</a>
</form>

<?php include '../templates/footer.php'; ?>