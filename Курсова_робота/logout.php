<?php
//Завершення сесії користувача та перехід на головну
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit;
?>