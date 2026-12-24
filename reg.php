<?php
$link = mysqli_connect('localhost', 'root', '', 'ramik');
if (!$link) die('Ошибка БД: ' . mysqli_connect_error());

$error = '';
$done  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Заполните все поля';
    } 
    else {
        $username = mysqli_real_escape_string($link, $username);
        $email = mysqli_real_escape_string($link, $email);
        $password = mysqli_real_escape_string($link, $password);

        $res = mysqli_query($link, "SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if (mysqli_num_rows($res) > 0) {
            $error = 'Такой пользователь уже существует';
        } else {
            mysqli_query($link,
                "INSERT INTO users (username, email, password)
                 VALUES ('$username', '$email', '$password')");
            $done = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<style>
    form { 
        text-align: 
        center; 
        padding-top: 10%; 
        font-size: 24px; 
    }
    input, button { 
        font-size: 16px; 
    }
</style>
<body>
    <form method="post" action="">
        <h1>Регистрация</h1>
        <input type="text" placeholder="Имя пользователя" name="username" required><br>
        <input type="email" placeholder="Email" name="email" required><br>
        <input type="password" placeholder="Пароль" name="password" required><br>
        <button type="submit">Зарегистрироваться</button><br>
        <button type="button" onclick="location.href='auth.php'">Авторизация</button>

        <?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <?php if ($done): ?><p style="color:green">Готово! <a href="auth.php">Войти</a></p><?php endif; ?>
    </form>
</body>
</html>