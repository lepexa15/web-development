<html>
<head>
<meta charset="utf-8">
<title>Завдання 27 - Варіант 8</title>
</head>
<body>
<h1>Заміна 0 та 1 у масиві з 30 елементів</h1>
<?php
$A = array();
$B = array();
for ($i = 0; $i < 30; $i++) {
    $A[$i] = rand(0, 1);
    if ($A[$i] == 0) {
        $B[$i] = 1;
    } else {
        $B[$i] = 0;
    }
}
echo "<table border='1'>";
echo "<tr><td>Початковий масив A</td><td>Результат заміни</td></tr>";
for ($i = 0; $i < 30; $i++) {
    echo "<tr>";
    echo "<td>" . $A[$i] . "</td>";
    echo "<td>" . $B[$i] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
</body>
</html>