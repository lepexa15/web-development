<?php
//Перевірка активної сесії та підключення до БД
session_start();
require_once 'db.php';
if (isset($_SESSION['user_id'])) {
    header("Location: catalog.php");
    exit;
}
$activeTab = 'login';
$errorMessage = '';
//Обробка форми авторизації
if (isset($_POST['login_submit'])) {
    $activeTab = 'login';
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $errorMessage = 'Перевірте правильність введення email та пароля.';
    } else {
        $emailSafe = mysqli_real_escape_string($db, $email);
        $res = mysqli_query($db, "SELECT * FROM users WHERE email = '$emailSafe' LIMIT 1");
        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = (int) $user['userid'];
                $_SESSION['user_name'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];
                if ($user['role'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: catalog.php");
                }
                exit;
            } else {
                $errorMessage = 'Невірний email або пароль.';
            }
        } else {
            $errorMessage = 'Користувача з такою поштою не знайдено.';
        }
    }
}
//Обробка форми реєстрації
if (isset($_POST['register_submit'])) {
    $activeTab = 'register';
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if (mb_strlen($fullname) < 3) {
        $errorMessage = 'Введіть коректне ім’я та прізвище (мінімум 3 символи).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Введіть коректну адресу електронної пошти.';
    } elseif (!preg_match('/^\+380\d{9}$/', $phone)) {
        $errorMessage = 'Телефон має відповідати формату +380XXXXXXXXX.';
    } elseif (strlen($password) < 6) {
        $errorMessage = 'Мінімальна довжина пароля - 6 символів.';
    } elseif ($password !== $confirm) {
        $errorMessage = 'Введені паролі не співпадають.';
    } else {
        $emailSafe = mysqli_real_escape_string($db, $email);
        $checkRes = mysqli_query($db, "SELECT userid FROM users WHERE email = '$emailSafe'");
        if ($checkRes && mysqli_num_rows($checkRes) > 0) {
            $errorMessage = 'Користувач із таким email уже зареєстрований.';
        } else {
            $nameSafe = mysqli_real_escape_string($db, $fullname);
            $phoneSafe = mysqli_real_escape_string($db, $phone);
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (fullname, email, phone, password, role)
                    VALUES ('$nameSafe', '$emailSafe', '$phoneSafe', '$passHash', 'user')";
            if (mysqli_query($db, $sql)) {
                $_SESSION['user_id'] = mysqli_insert_id($db);
                $_SESSION['user_name'] = $fullname;
                $_SESSION['role'] = 'user';
                header("Location: catalog.php");
                exit;
            } else {
                $errorMessage = 'Помилка збереження даних у базу.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід та реєстрація - Електронний каталог меблів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Шапка -->
    <header>
        <div class="container header-inner">
            <a href="index.php" class="logo">Електронний каталог меблів</a>
            <nav>
                <ul>
                    <li><a href="index.php">Головна</a></li>
                    <li><a href="catalog.php">Каталог товарів</a></li>
                    <li><a href="auth.php" class="active">Вхід/Реєстрація</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <!-- Форми входу та реєстрації -->
        <div class="form-box">
            <div class="tabs">
                <button type="button" class="tab-btn <?php echo $activeTab === 'login' ? 'active' : ''; ?>" onclick="switchAuthTab('loginForm', this)">Авторизація</button>
                <button type="button" class="tab-btn <?php echo $activeTab === 'register' ? 'active' : ''; ?>" onclick="switchAuthTab('registerForm', this)">Реєстрація</button>
            </div>
            <?php if ($errorMessage !== ''): ?>
                <div class="warning-box" style="border-color: #c92a2a; color: #c92a2a;">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>
            <form id="loginForm" action="auth.php" method="post" style="display: <?php echo $activeTab === 'login' ? 'block' : 'none'; ?>;" onsubmit="return validateLoginForm()" novalidate>
                <h2>Вхід у систему</h2>
                <div class="form-row" id="loginEmailRow">
                    <label for="loginEmail">Електронна пошта (Email):</label>
                    <input type="email" id="loginEmail" name="email" placeholder="user@example.com" value="<?php echo isset($_POST['email']) && $activeTab === 'login' ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <div class="error-text">* Введіть коректний email</div>
                </div>
                <div class="form-row" id="loginPassRow">
                    <label for="loginPassword">Пароль:</label>
                    <input type="password" id="loginPassword" name="password" placeholder="Мінімум 6 символів">
                    <div class="error-text">* Пароль має містити не менше 6 символів</div>
                </div>
                <button type="submit" name="login_submit" class="btn">Увійти</button>
            </form>

            <form id="registerForm" action="auth.php" method="post" style="display: <?php echo $activeTab === 'register' ? 'block' : 'none'; ?>;" onsubmit="return validateRegisterForm()" novalidate>
                <h2>Реєстрація користувача</h2>
                <div class="form-row" id="regNameRow">
                    <label for="regName">Ім'я та прізвище:</label>
                    <input type="text" id="regName" name="fullname" placeholder="Петренко Олександр" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                    <div class="error-text">* Введіть коректне ім'я (мінімум 3 літери)</div>
                </div>
                <div class="form-row" id="regEmailRow">
                    <label for="regEmail">Електронна пошта (Email):</label>
                    <input type="email" id="regEmail" name="email" placeholder="user@example.com" value="<?php echo isset($_POST['email']) && $activeTab === 'register' ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <div class="error-text">* Введіть коректний email</div>
                </div>
                <div class="form-row" id="regPhoneRow">
                    <label for="regPhone">Телефон:</label>
                    <input type="tel" id="regPhone" name="phone" placeholder="+380XXXXXXXXX" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    <div class="error-text">* Формат телефону: +380XXXXXXXXX</div>
                </div>
                <div class="form-row" id="regPassRow">
                    <label for="regPassword">Пароль:</label>
                    <input type="password" id="regPassword" name="password" placeholder="Мінімум 6 символів">
                    <div class="error-text">* Мінімальна довжина пароля - 6 символів</div>
                </div>
                <div class="form-row" id="regConfirmRow">
                    <label for="regConfirm">Повторіть пароль:</label>
                    <input type="password" id="regConfirm" name="confirm" placeholder="Повторіть пароль">
                    <div class="error-text">* Паролі не співпадають</div>
                </div>
                <button type="submit" name="register_submit" class="btn">Зареєструватися</button>
            </form>
        </div>
    </main>
    <!-- Футер -->
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
    <script src="script.js"></script>
    <script>
        //Клієнтська перевірка форми входу
        function validateLoginForm() {
            let email = document.getElementById("loginEmail").value.trim();
            let pass = document.getElementById("loginPassword").value;
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let isValid = true;

            if (!setFieldError("loginEmailRow", emailPattern.test(email))) {
                isValid = false;
            }
            if (!setFieldError("loginPassRow", pass.length >= 6)) {
                isValid = false;
            }
            return isValid;
        }
        //Клієнтська перевірка форми реєстрації
        function validateRegisterForm() {
            let name = document.getElementById("regName").value.trim();
            let email = document.getElementById("regEmail").value.trim();
            let phone = document.getElementById("regPhone").value.trim();
            let pass = document.getElementById("regPassword").value;
            let confirm = document.getElementById("regConfirm").value;
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let phonePattern = /^\+380\d{9}$/;
            let isValid = true;
            if (!setFieldError("regNameRow", name.length >= 3)) {
                isValid = false;
            }
            if (!setFieldError("regEmailRow", emailPattern.test(email))) {
                isValid = false;
            }
            if (!setFieldError("regPhoneRow", phonePattern.test(phone))) {
                isValid = false;
            }
            if (!setFieldError("regPassRow", pass.length >= 6)) {
                isValid = false;
            }
            if (!setFieldError("regConfirmRow", confirm === pass && confirm.length >= 6)) {
                isValid = false;
            }
            return isValid;
        }
    </script>
</body>
</html>