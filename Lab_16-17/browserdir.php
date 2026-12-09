<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат завантаження зображення</title>
</head>
<body>
<?php
require_once 'functions.php';
if (isset($_POST['add'])) {
    $error = '';
    $savedPath = uploadProductImage('image', $error);
    if ($savedPath !== false) {
        echo '<p>Зображення успішно завантажене. Шлях на сервері: <b>' . $savedPath . '</b></p>';
        echo '<img src="' . $savedPath . '" width="250" alt="Завантажене зображення">';
    } else {
        echo '<p style="color: red;">Помилка: ' . $error . '</p>';
    }
}
?>
<p><a href="upload_form.html">Повернутися до форми</a></p>
</body>
</html>