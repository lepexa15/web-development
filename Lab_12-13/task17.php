<html>
<head>
<meta charset="utf-8">
<title>Завдання 17 - Оператор if-else</title>
</head>
<body>
<h1>Перевірка температури (if-else)</h1>
<form method="POST">
Введіть температуру: <input type="text" name="temp">
<input type="submit" value="Перевірити">
</form>
<br>
<?php
if (isset($_POST["temp"])) {
    $temp = $_POST["temp"];
    if ($temp >= 25 && $temp <= 30) {
        echo "Температура комфортна";
    } else {
        echo "Температура не комфортна";
    }
}
?>
</body>
</html>