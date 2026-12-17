<?php
//Підключення до бази даних MySQL
$db = mysqli_connect("localhost", "root", "", "furniture_catalog");
if (!$db) {
    die("Помилка підключення до бази даних: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");
?>