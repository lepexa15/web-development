<html>
<head>
<meta charset="utf-8">
<title>Завдання 26 - Варіант 8</title>
</head>
<body>
<h1>Розрахунок боргу студента за 10 місяців</h1>
<?php
$stipendia = 50;
$vytraty = 80;
$borg = 0;
echo "<table border='1'>";
echo "<tr><td>Місяць</td><td>Витрати (грн)</td><td>Борг за місяць (грн)</td></tr>";
for ($i = 1; $i <= 10; $i++) {
    $riznytsia = $vytraty - $stipendia;
    $borg = $borg + $riznytsia;
    echo "<tr>";
    echo "<td>" . $i . "</td>";
    echo "<td>" . round($vytraty, 2) . "</td>";
    echo "<td>" . round($riznytsia, 2) . "</td>";
    echo "</tr>";
    $vytraty = $vytraty + $vytraty * 0.02;
}
echo "</table><br>";
echo "Сума боргу за 10 місяців: " . round($borg, 2) . " грн.";
?>
</body>
</html>