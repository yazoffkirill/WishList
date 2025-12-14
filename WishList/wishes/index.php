<?php
require 'c:\OpenServer\domains\WishList\config\database.php';
require 'c:\OpenServer\domains\WishList\includes\auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

// Мои желания
$stmt = $pdo->prepare("SELECT * FROM wishes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([getCurrentUserId()]);
$my_wishes = $stmt->fetchAll();

// Желания всех пользователей
$stmt = $pdo->query("
    SELECT w.*, u.username 
    FROM wishes w 
    JOIN users u ON w.user_id = u.id 
    ORDER BY w.created_at DESC
");
$all_wishes = $stmt->fetchAll();

$title = 'Мои желания';
include '../templates/header.php';
?>

<h2>Мои желания</h2>
<?php if (empty($my_wishes)): ?>
    <p>У вас пока нет желаний. <a href="create.php">Добавить первое желание</a></p>
<?php else: ?>
    <?php foreach ($my_wishes as $wish): ?>
        <div class="wish">
            <h3><?php echo htmlspecialchars($wish['title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($wish['description'])); ?></p>
            <small>Создано: <?php echo $wish['created_at']; ?></small>
            <div class="actions">
                <a href="edit.php?id=<?php echo $wish['id']; ?>">Редактировать</a>
                <a href="delete.php?id=<?php echo $wish['id']; ?>" onclick="return confirm('Удалить?')">Удалить</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<h2>Желания других пользователей</h2>
<?php foreach ($all_wishes as $wish): ?>
    <?php if ($wish['user_id'] != getCurrentUserId()): ?>
        <div class="wish">
            <small>Автор: <?php echo htmlspecialchars($wish['username']); ?></small>
            <h3><?php echo htmlspecialchars($wish['title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($wish['description'])); ?></p>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php include 'c:\OpenServer\domains\WishList\templates\footer.php'; ?>