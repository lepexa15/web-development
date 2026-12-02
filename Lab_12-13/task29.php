<?php
function setPageFont($color = "black", $font = "Times New Roman")
{
    $color = trim($color);
    $font = trim($font);
    return sprintf("color: %s; font-family: '%s';", $color, $font);
}
$color = "black";
$font = "Times New Roman";
if (isset($_POST["color"]) && isset($_POST["font"])) {
    $color = $_POST["color"];
    $font = $_POST["font"];
}
$pageStyle = setPageFont($color, $font);
?>
<html>
<head>
<meta charset="utf-8">
<title>Завдання 29 - Варіант 8</title>
</head>
<body style="<?php echo $pageStyle; ?>">
<h1>Зміна кольору та типу шрифту вебсторінки</h1>
<form method="POST">
Оберіть колір шрифту:
<select name="color">
    <option value="black">Чорний (black)</option>
    <option value="blue">Синій (blue)</option>
    <option value="green">Зелений (green)</option>
    <option value="red">Червоний (red)</option>
</select>
<br><br>
Оберіть тип шрифту:
<select name="font">
    <option value="Times New Roman">Times New Roman</option>
    <option value="Arial">Arial</option>
    <option value="Courier New">Courier New</option>
    <option value="Verdana">Verdana</option>
</select>
<br><br>
<input type="submit" value="Змінити">
</form>
<p>Приклад тексту на сторінці</p>
<p>Обраний стиль: <?php echo $pageStyle; ?></p>
</body>
</html>