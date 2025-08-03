<?php
header('Content-Type: text/html; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Подключение к базе данных
$connection = new mysqli('localhost', 'root', '', 'wordpress');
if ($connection->connect_error) {
    die("Ошибка подключения: " . $connection->connect_error);
}

// Получение данных из формы
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($username) || empty($password)) {
    echo "<script>alert('Поля не должны быть пустыми'); window.location.href='register.html';</script>";
    exit;
}

// Хеширование пароля
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Проверка: существует ли пользователь
    $check = $connection->prepare("SELECT id FROM user WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Пользователь уже существует'); window.location.href='register.html';</script>";
    } else {
        // Вставка нового пользователя
        $stmt = $connection->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashedPassword);

        if ($stmt->execute()) {
            echo "<script>alert('Вы успешно зарегистрировались'); window.location.href='login.html';</script>";
header("Location: login.html");
exit();

        } else {
            echo "<script>alert('Ошибка при регистрации: " . $stmt->error . "'); window.location.href='register.html';</script>";
        }

        $stmt->close();
    }

    $check->close();
} catch (Exception $e) {
    echo "<strong>Ошибка SQL:</strong> " . $e->getMessage();
}

$connection->close();
?>
