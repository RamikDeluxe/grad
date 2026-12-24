<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$link = mysqli_connect('localhost', 'root', '', 'ramik');
if (!$link) die('Ошибка БД: ' . mysqli_connect_error());

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');

    if ($full_name === '' || $phone === '' || $address === '') {
        $error = 'Заполните все поля';
    }

    elseif (!preg_match('/^[А-Яа-яЁёA-Za-z\s]+$/u', $full_name)) {
        $error = 'Имя может содержать только буквы и пробелы';
    }

    elseif (!preg_match('/^[\d\+\-\s\(\)]+$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 5) {
        $error = 'Телефон может содержать только цифры и символы + - ( )';
    }
    else {
        $full_name = mysqli_real_escape_string($link, $full_name);
        $phone = mysqli_real_escape_string($link, $phone);
        $address = mysqli_real_escape_string($link, $address);

        mysqli_query($link,
            "INSERT INTO patients (full_name, phone, address)
             VALUES ('$full_name', '$phone', '$address')");

        header('Location: main.php');
        exit;
    }
}

$patients = mysqli_query($link, "SELECT * FROM patients ORDER BY id DESC");
$doctors = mysqli_query($link, "SELECT * FROM doctors  ORDER BY id");
$appts = mysqli_query($link,
    "SELECT a.visit_date, a.diagnosis, d.full_name AS doctor, p.full_name AS patient
     FROM appointments a
     JOIN doctors  d ON d.id = a.doctor_id
     JOIN patients p ON p.id = a.patient_id
     ORDER BY a.visit_date DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Больница - главная</title>
    <style>
        body { font-family: sans-serif; max-width: 1000px; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
        th { background: #f0f0f0; }
        form { margin-bottom: 20px; }
        input { padding: 4px; margin: 3px 0; }
        .err { color: red; }
        .top { display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="top">
        <span>Вы вошли как <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
        <a href="logout.php">Выйти</a>
    </div>

    <h2>Добавить пациента</h2>
    <form method="post" action="">
        <input type="text" name="full_name" placeholder="ФИО (только буквы)" required><br>
        <input type="text" name="phone"     placeholder="Телефон (цифры, + -)" required><br>
        <input type="text" name="address"   placeholder="Адрес" required><br>
        <button type="submit">Добавить</button>
        <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    </form>

    <h2>Пациенты</h2>
    <table>
        <tr><th>ID</th><th>ФИО</th><th>Телефон</th><th>Адрес</th></tr>
        <?php while ($p = mysqli_fetch_assoc($patients)): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['full_name']) ?></td>
                <td><?= htmlspecialchars($p['phone']) ?></td>
                <td><?= htmlspecialchars($p['address']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>Врачи</h2>
    <table>
        <tr><th>ID</th><th>ФИО</th><th>Специальность</th><th>Телефон</th></tr>
        <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><?= htmlspecialchars($d['full_name']) ?></td>
                <td><?= htmlspecialchars($d['specialty']) ?></td>
                <td><?= htmlspecialchars($d['phone']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>Записи на приём</h2>
    <table>
        <tr><th>Дата</th><th>Пациент</th><th>Врач</th><th>Диагноз</th></tr>
        <?php while ($a = mysqli_fetch_assoc($appts)): ?>
            <tr>
                <td><?= $a['visit_date'] ?></td>
                <td><?= htmlspecialchars($a['patient']) ?></td>
                <td><?= htmlspecialchars($a['doctor']) ?></td>
                <td><?= htmlspecialchars($a['diagnosis']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>