<html>
<head>
<meta charset="utf-8">
<title>Завдання 25 - Варіант 8</title>
</head>
<body>
<h1>Обчислення виразу</h1>
<form method="POST">
Введіть a: <input type="text" name="a"><br><br>
Введіть b: <input type="text" name="b"><br><br>
<input type="submit" value="Обчислити">
</form>
<br>
<?php
if (isset($_POST["a"]) && isset($_POST["b"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    if ($a > $b) {
        $x = $a * $b - 1;
        echo "Результат X = " . $x;
    } elseif ($a == $b) {
        $x = 255;
        echo "Результат X = " . $x;
    } else {
        if ($b != 0) {
            $x = ($a - 5) / $b;
            echo "Результат X = " . $x;
        } else {
            echo "Ділення на нуль неможливе";
        }
    }
}
?>
</body>
</html>