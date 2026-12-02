<html>
<head>
<meta charset="utf-8">
<title>Завдання 28 - Середній бал групи</title>
</head>
<body>
<h1>Успішність студентів групи</h1>
<?php
$students = array(
    "Лєпіхін" => 92.5,
    "Іваненко" => 88.0,
    "Дуб" => 85.5,
    "Добренко" => 81.0,
    "Мельник" => 79.5
);
function showTable($arr)
{
    echo "<table border='1'>";
    echo "<tr><td>Прізвище студента</td><td>Середній бал</td></tr>";
    foreach ($arr as $surname => $ball) {
        echo "<tr>";
        echo "<td>$surname</td>";
        echo "<td>$ball</td>";
        echo "</tr>";
    }
    echo "</table><br>";
}
function getGroupAverage($arr)
{
    $sum = 0;
    foreach ($arr as $ball) {
        $sum += $ball;
    }
    return round($sum / count($arr), 2);
}
showTable($students);
echo "Середній бал групи: " . getGroupAverage($students);
?>
</body>
</html>