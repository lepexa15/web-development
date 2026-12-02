<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат авторизації - Електронний каталог меблів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-inner">
            <a href="auth.html" class="logo">Електронний каталог меблів</a>
        </div>
    </header>
    <main class="container">
        <div class="box">
            <h1>Результат обробки форми авторизації</h1>
            <?php
            if (isset($_POST["submit"])) {
                $auth = array(
                    "email" => $_POST["email"],
                    "password" => $_POST["password"]
                );
                echo "<p>Виконується вхід користувача: <b>" . $auth["email"] . "</b></p>";
                echo "<p>Електронна пошта: " . $auth["email"] . "<br>";
                echo "Введений пароль: " . $auth["password"] . "</p><br>";
                echo "<h3>Дані авторизації у PHP-масиві:</h3>";
                echo "<pre>";
                print_r($auth);
                echo "</pre>";
            }
            ?>
            <br>
            <a href="auth.html" class="btn btn-small">Назад до форми</a>
        </div>
    </main>
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
</body>
</html>