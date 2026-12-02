<html>
<head>
<meta charset="utf-8">
<title>Завдання 18 - Оператор switch</title>
</head>
<body>
<h1>Оцінка погоди (switch)</h1>
<form method="POST">
Введіть температуру(від 23 до 33): <input type="text" name="temp">
<input type="submit" value="Перевірити">
</form>
<br>
<?php
if (isset($_POST["temp"])) {
    $temp = $_POST["temp"];
    switch ($temp) {
        case 23:
        case 24:
        case 25:
        case 26:
            echo "Приємна погода";
            break;
        case 27:
        case 28:
        case 29:
        case 30:
            echo "Все ще приємна погода";
            break;
        case 31:
        case 32:
        case 33:
            echo "Становится жарковато";
            break;
        default:
            echo "Значення поза діапазоном 23-33";
    }
}
?>
</body>
</html>