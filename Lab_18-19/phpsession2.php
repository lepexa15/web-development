<?php
if (isset($_POST['PHPSESSID'])) {
    session_id(trim($_POST['PHPSESSID']));
}
session_start();
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Зчитування даних сеансу</title>
</head>
<body>
<center>
    <h1>Зчитування даних сеансу</h1>
    <?php
    if (isset($_SESSION['temperature'])) {
        echo "Значення температури складає " . $_SESSION['temperature'];
    }
    ?>
</center>
</body>
</html>