<?php
//Перевірка доступу та отримання даних товару за ID
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$sql = "SELECT goods.*, categories.catname FROM goods JOIN categories ON goods.catid = categories.catid WHERE goods.goodsid = $id LIMIT 1";
$res = mysqli_query($db, $sql);
$item = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Детальна інформація про товар - Електронний каталог меблів</title>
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
                    <li><a href="catalog.php" class="active">Каталог товарів</a></li>
                    <?php if ($isAdmin): ?>
                        <li><a href="admin.php">Адміністратор</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Вийти (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <p style="margin-bottom: 15px;">
            <a href="catalog.php" class="btn btn-small">← Назад до каталогу</a>
        </p>
	<!-- Картка товару -->
        <?php if ($item): ?>
            <div class="product-details-box">
                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['namemodel']); ?>" class="product-img-large">
                <div>
                    <div class="product-meta">Категорія: <?php echo htmlspecialchars($item['catname']); ?></div>
                    <h1><?php echo htmlspecialchars($item['namemodel']); ?></h1>
                    <div class="product-price" style="font-size: 20px;">Ціна: <?php echo $item['price']; ?> грн</div>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <table class="details-table">
                        <tr><td>Виробник</td><td><?php echo htmlspecialchars($item['manufacturer']); ?></td></tr>
                        <tr><td>Габарити (Ш×Г×В)</td><td><?php echo htmlspecialchars($item['dimensions']); ?></td></tr>
                        <tr><td>Матеріал</td><td><?php echo htmlspecialchars($item['material']); ?></td></tr>
                        <tr><td>Код товару</td><td>#<?php echo $item['goodsid']; ?></td></tr>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="box">
                <p>Товар не знайдено в базі даних.</p>
            </div>
        <?php endif; ?>
    </main>
    <!-- Футер -->
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
</body>
</html>