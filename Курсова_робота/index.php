<?php
// Перевірка сесії та отримання списку категорій з БД
session_start();
require_once 'db.php';
$isAuth = isset($_SESSION['user_id']);
$isAdmin = ($isAuth && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$categoriesResult = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
$catDescriptions = array(
    1 => 'Прямі та кутові дивани, м’які крісла, пуфи, двоспальні ліжка.',
    2 => 'Шафи розпашні та шафи-купе, комоди, тумби під телевізор, пенали.',
    3 => 'Кухонні модульні секції, обідні столи та стільці.',
    4 => 'Письмові та комп’ютерні столи, офісні крісла, стелажі для документів.',
    5 => 'Настінні полиці, дзеркала, журнальні столики.'
);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна сторінка - Електронний каталог меблів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Шапка -->
    <header>
        <div class="container header-inner">
            <a href="index.php" class="logo">Електронний каталог меблів</a>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Головна</a></li>
                    <li><a href="catalog.php">Каталог товарів</a></li>
                    <?php if (!$isAuth): ?>
                        <li><a href="auth.php">Вхід/Реєстрація</a></li>
                    <?php else: ?>
                        <?php if ($isAdmin): ?>
                            <li><a href="admin.php">Адміністратор</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Вийти (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div class="box">
            <h1>Електронний каталог м’яких та корпусних меблів</h1>
            <p>
                Інформаційна система призначена для перегляду асортименту меблевої
                продукції, пошуку товарів за назвою та фільтрування за виробником.
            </p>
            <?php if (!$isAuth): ?>
                <div class="warning-box">
                    <strong>Увага:</strong> перегляд каталогу товарів доступний лише зареєстрованим користувачам.
                    Для переходу до каталогу виконайте вхід або зареєструйтеся.
                </div>
                <a href="auth.php" class="btn">Перейти до входу / реєстрації</a>
            <?php else: ?>
                <a href="catalog.php" class="btn">Перейти до каталогу</a>
            <?php endif; ?>
        </div>
        <!-- Слайдер -->
        <div class="slider" id="mainSlider">
            <div class="slide active">
                <img src="images/slide1.jpg" alt="М’які меблі" class="slide-img">
                <div class="slide-text">
                    <h3>М’які меблі для вітальні та спальні</h3>
                    <p>Дивани, крісла та ліжка від українських виробників з гарантією якості.</p>
                </div>
            </div>
            <div class="slide">
                <img src="images/slide2.jpg" alt="Корпусні меблі" class="slide-img">
                <div class="slide-text">
                    <h3>Корпусні меблі для дому та офісу</h3>
                    <p>Шафи-купе, комоди, стелажі, комп’ютерні столи та кухонні гарнітури.</p>
                </div>
            </div>
            <div class="slide">
                <img src="images/slide3.jpg" alt="Пошук та фільтрація" class="slide-img">
                <div class="slide-text">
                    <h3>Зручний пошук та фільтрація в каталозі</h3>
                    <p>Швидкий підбір меблів за категорією, назвою виробу або фабрикою-виробником.</p>
                </div>
            </div>
            <a class="prev" onclick="plusSlide(-1)">❮</a>
            <a class="next" onclick="plusSlide(1)">❯</a>
            <div class="slider-dots">
                <span class="slider-dots_item active" onclick="currentSlide(1)"></span>
                <span class="slider-dots_item" onclick="currentSlide(2)"></span>
                <span class="slider-dots_item" onclick="currentSlide(3)"></span>
            </div>
        </div>
        <h2>Категорії товарів у системі</h2>
        <div class="categories-list">
            <?php while ($cat = mysqli_fetch_assoc($categoriesResult)): ?>
                <div class="category-item">
                    <h3><?php echo htmlspecialchars($cat['catname']); ?></h3>
                    <p>
                        <?php
                        $cid = (int) $cat['catid'];
                        echo isset($catDescriptions[$cid]) ? $catDescriptions[$cid] : 'Асортимент меблів даної категорії.';
                        ?>
                    </p>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
    <!-- Футер -->
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>