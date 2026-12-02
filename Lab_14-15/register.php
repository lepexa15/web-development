<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат реєстрації - Електронний каталог меблів</title>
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
            <h1>Результат обробки форми реєстрації</h1>
            <?php
            if (isset($_POST["submit"])) {
                $user = array(
                    "name" => $_POST["name"],
                    "email" => $_POST["email"],
                    "phone" => $_POST["phone"],
                    "password" => $_POST["password"],
                    "confirm" => $_POST["confirm"]
                );
                echo "<div class='status-box'>Користувача успішно зареєстровано!</div>";
                echo "<p>Ім'я та прізвище: " . $user["name"] . "<br>";
                echo "Електронна пошта: " . $user["email"] . "<br>";
                echo "Телефон: " . $user["phone"] . "<br>";
                echo "Пароль: " . $user["password"] . "<br>";
                echo "Підтвердження пароля: " . $user["confirm"] . "</p><br>";
                echo "<h3>Дані реєстрації у PHP-масиві:</h3>";
                echo "<pre>";
                print_r($user);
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