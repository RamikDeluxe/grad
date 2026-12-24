<?php
session_start();
$link = mysqli_connect('localhost', 'root', '', 'ramik');
if (!$link) die('Ошибка БД: ' . mysqli_connect_error());

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Заполните все поля';
    } else {
        $email = mysqli_real_escape_string($link, $email);
        $password = mysqli_real_escape_string($link, $password);

        $res  = mysqli_query($link, "SELECT * FROM users WHERE email = '$email' AND password = '$password'");
        $user = mysqli_fetch_assoc($res);

        if (!$user) {
            $error = 'Неверный email или пароль';
        } 
        else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: main.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
</head>
<style>
    form { text-align: center; padding-top: 10%; font-size: 24px; }
    input, button { font-size: 16px; }
</style>
<body>
    <form method="post" action="">
        <h1>Авторизация</h1>
        <input type="email" placeholder="Email" name="email" required><br>
        <input type="password" placeholder="Пароль" name="password" required><br>
        <button type="submit">Войти</button><br>
        <button type="button" onclick="location.href='reg.php'">Регистрация</button>

        <?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    </form>
</body>
</html>