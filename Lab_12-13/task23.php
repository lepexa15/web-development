<html>
<head>
<meta charset="utf-8">
<title>Завдання 23 - Переривання циклу</title>
</head>
<body>
<h1>Переривання циклу DO-WHILE</h1>
<?php
$valute = 1;
$i = 1;
do {
    $valute *= 2;
    $i += 1;
    if ($valute == 4) {
        echo "Кінець циклу<br />";
        break;
    }
    echo "Число " . $valute . "<br />";
} while ($i <= 10);
?>
</body>
</html>