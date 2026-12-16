<?php
// відкриваємо сесію
session_start();
if (!isset($_SESSION['logged_user'])) {
    header("Location: index.php");
    exit;
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Закрита сторінка</title>
</head>
<body>
    Вітаємо, <?php echo $_SESSION['logged_user']; ?>, ви перейшли на закриту сторінку сайта!!! :)
    <button onclick="window.location.href='logout.php'">Logout</button>
</body>
</html>