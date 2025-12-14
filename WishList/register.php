<?php
require 'config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['password_confirm']) {
        $error = 'Пароли не совпадают';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt->execute([$_POST['username'], $_POST['email'], $password_hash]);
            header('Location: login.php');
            exit;
        } catch(PDOException $e) {
            $error = 'Пользователь с таким email или именем уже существует';
        }
    }
}

$title = 'Регистрация';
include 'templates/header.php';
?>

<h2>Регистрация</h2>
<?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Имя пользователя" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <input type="password" name="password_confirm" placeholder="Подтвердите пароль" required>
    <button type="submit">Зарегистрироваться</button>
</form>
<p>Уже есть аккаунт? <a href="login.php">Войдите</a></p>

<?php include 'templates/footer.php'; ?>