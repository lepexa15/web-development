<?php
//Перевірка авторизації та отримання параметрів фільтрації
session_start();
require_once 'db.php';
$isAuth = isset($_SESSION['user_id']);
$isAdmin = ($isAuth && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$selectedCat = isset($_GET['catid']) ? (int) $_GET['catid'] : 0;
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$selectedManufacturer = isset($_GET['manufacturer']) ? trim($_GET['manufacturer']) : 'all';
$categoriesResult = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
$manufacturersResult = mysqli_query($db, "SELECT DISTINCT manufacturer FROM goods ORDER BY manufacturer");
//Формування SQL-запиту для вибірки товарів
$where = array();
if ($selectedCat > 0) {
    $where[] = "goods.catid = $selectedCat";
}
if ($searchQuery !== '') {
    $searchSafe = mysqli_real_escape_string($db, $searchQuery);
    $where[] = "goods.namemodel LIKE '%$searchSafe%'";
}
if ($selectedManufacturer !== '' && $selectedManufacturer !== 'all') {
    $manSafe = mysqli_real_escape_string($db, $selectedManufacturer);
    $where[] = "goods.manufacturer = '$manSafe'";
}
$sqlGoods = "SELECT goods.*, categories.catname FROM goods JOIN categories ON goods.catid = categories.catid";
if (count($where) > 0) {
    $sqlGoods .= " WHERE " . implode(" AND ", $where);
}
$sqlGoods .= " ORDER BY goods.goodsid";
$goodsResult = mysqli_query($db, $sqlGoods);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товарів - Електронний каталог меблів</title>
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
        <h1>Каталог меблів</h1>
        <?php if (!$isAuth): ?>
            <div class="box">
                <div class="warning-box">
                    <strong>Доступ обмежено:</strong> перегляд каталогу товарів доступний лише зареєстрованим користувачам.
                </div>
                <a href="auth.php" class="btn">Увійти або зареєструватися</a>
            </div>
        <?php else: ?>
	    <!-- Вкладки категорій -->
            <div class="tabs">
                <a href="catalog.php" class="tab-btn <?php echo $selectedCat === 0 ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">Усі категорії</a>
                <?php while ($cat = mysqli_fetch_assoc($categoriesResult)): ?>
                    <a href="catalog.php?catid=<?php echo $cat['catid']; ?>"
                       class="tab-btn <?php echo $selectedCat === (int) $cat['catid'] ? 'active' : ''; ?>"
                       style="text-decoration: none; <?php echo $selectedCat === (int) $cat['catid'] ? 'color: #ffffff;' : 'color: inherit;'; ?>">
                        <?php echo htmlspecialchars($cat['catname']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
	    <!-- Панель пошуку та фільтрації -->
            <form action="catalog.php" method="get" class="filter-bar">
                <?php if ($selectedCat > 0): ?>
                    <input type="hidden" name="catid" value="<?php echo $selectedCat; ?>">
                <?php endif; ?>
                <div class="filter-field">
                    <label for="searchInput">Пошук за назвою товару:</label>
                    <input type="text" id="searchInput" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Наприклад: Диван, Шафа, Стіл...">
                </div>
                <div class="filter-field">
                    <label for="manufacturerFilter">Фільтр за виробником:</label>
                    <select id="manufacturerFilter" name="manufacturer">
                        <option value="all">Усі виробники</option>
                        <?php while ($man = mysqli_fetch_assoc($manufacturersResult)): ?>
                            <option value="<?php echo htmlspecialchars($man['manufacturer']); ?>" <?php if ($selectedManufacturer === $man['manufacturer']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($man['manufacturer']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Знайти</button>
                <a href="catalog.php" class="btn btn-secondary">Скинути</a>
            </form>
	    <!-- Сітка товарів -->
            <div class="products-grid">
                <?php if ($goodsResult && mysqli_num_rows($goodsResult) > 0): ?>
                    <?php while ($item = mysqli_fetch_assoc($goodsResult)): ?>
                        <div class="product-card">
                            <div>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['namemodel']); ?>" class="product-img">
                                <div class="product-meta">Категорія: <?php echo htmlspecialchars($item['catname']); ?></div>
                                <h3><?php echo htmlspecialchars($item['namemodel']); ?></h3>
                                <div class="product-meta">Виробник: <strong><?php echo htmlspecialchars($item['manufacturer']); ?></strong></div>
                                <div class="product-meta">Габарити: <?php echo htmlspecialchars($item['dimensions']); ?></div>
                            </div>
                            <div>
                                <div class="product-price"><?php echo $item['price']; ?> грн</div>
                                <a href="product.php?id=<?php echo $item['goodsid']; ?>" class="btn btn-small">Детальніше</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Товарів за вказаними параметрами не знайдено.</p>
                <?php endif; ?>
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