<?php
// відкриваємо сесію
session_start();
// чи дані були відправлені формою?
if (isset($_POST["user_name"]) && isset($_POST["user_pass"])) {
    if (($_POST["user_name"] == "user") && ($_POST["user_pass"] == "111")) {
        // запам'ятовуємо ім'я користувача
        $_SESSION['logged_user'] = $_POST["user_name"];
        header("Location: secretplace.php");
        exit;
    }
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Помилка входу</title>
</head>
<body>
    Ви ввели неправильний пароль!<br>
    <a href="index.php">Повернутися до форми входу</a>
</body>
</html>