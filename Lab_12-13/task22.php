<html>
<head>
<meta charset="utf-8">
<title>Завдання 22 - Цикл DO-WHILE</title>
</head>
<body>
<h1>Використання циклу DO-WHILE</h1>
<?php
$valute = 1;
$i = 1;
do {
    $valute *= 2;
    $i += 1;
    echo "Число " . $valute . "<br />";
} while ($i <= 10);
?>
</body>
</html>