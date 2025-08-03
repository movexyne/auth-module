<?php
header('Content-Type: text/html; charset=utf-8');

// Подключение к базе данных
$connection = new mysqli('localhost', 'root', '', 'wordpress');
if ($connection->connect_error) {
    die("Ошибка подключения: " . $connection->connect_error);
}

// Получение данных из формы
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Проверка: существует ли пользователь
$stmt = $connection->prepare("SELECT password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    // Пользователь не найден
    echo "<script>alert('Такого пользователя не существует'); window.location.href='login.html';</script>";
} else {
    // Получаем хешированный пароль
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();

    if (password_verify($password, $hashedPassword)) {
        // Пароль верный
        session_start();
$_SESSION['username'] = $username; // имя из формы или базы

header("Location: welcome.php");
exit();
    } else {
        // Неверный пароль
        echo "<script>alert('Неправильно введен пароль'); window.location.href='login.html';</script>";
    }
}

$stmt->close();
$connection->close();
?>
