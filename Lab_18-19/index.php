<?php
// відкриваємо сесію
session_start();
if (isset($_SESSION['logged_user'])) {
    header("Location: secretplace.php");
    exit;
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Введіть пароль</title>
</head>
<body>
<form action="authorize.php" method="post">
    Логін: <input type="text" name="user_name"><br>
    Пароль: <input type="password" name="user_pass"><br>
    <input type="submit" name="Submit" value="Увійти">
    <button type="button" onclick="window.location.href='logout.php'">Logout</button>
</form>
</body>
</html>