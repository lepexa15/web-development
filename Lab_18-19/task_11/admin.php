<?php
//Перевірка прав адміністратора та підключення модулів
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit;
}
require_once 'db.php';
require_once 'functions.php';
$statusMessage = '';
$errorMessage = '';
function addCategory($db, $catname)
{
    $name = mysqli_real_escape_string($db, trim($catname));
    $sql = "INSERT INTO categories (catname) VALUES ('$name')";
    return mysqli_query($db, $sql);
}
//Функції для роботи з таблицями БД
function addGood($db, $data, $imagePath)
{
    $namemodel = mysqli_real_escape_string($db, trim($data['namemodel']));
    $catid = (int) $data['catid'];
    $manufacturer = mysqli_real_escape_string($db, trim($data['manufacturer']));
    $dimensions = mysqli_real_escape_string($db, trim($data['dimensions']));
    $material = mysqli_real_escape_string($db, trim($data['material']));
    $image = mysqli_real_escape_string($db, $imagePath);
    $price = (float) $data['price'];
    $description = mysqli_real_escape_string($db, trim($data['description']));
    $sql = "INSERT INTO goods (namemodel, catid, manufacturer, dimensions, material, image, price, description)
            VALUES ('$namemodel', $catid, '$manufacturer', '$dimensions', '$material', '$image', $price, '$description')";
    return mysqli_query($db, $sql);
}
function updateGood($db, $id, $data, $imagePath)
{
    $goodsid = (int) $id;
    $namemodel = mysqli_real_escape_string($db, trim($data['namemodel']));
    $catid = (int) $data['catid'];
    $manufacturer = mysqli_real_escape_string($db, trim($data['manufacturer']));
    $dimensions = mysqli_real_escape_string($db, trim($data['dimensions']));
    $material = mysqli_real_escape_string($db, trim($data['material']));
    $image = mysqli_real_escape_string($db, $imagePath);
    $price = (float) $data['price'];
    $description = mysqli_real_escape_string($db, trim($data['description']));
    $sql = "UPDATE goods SET
                namemodel = '$namemodel',
                catid = $catid,
                manufacturer = '$manufacturer',
                dimensions = '$dimensions',
                material = '$material',
                image = '$image',
                price = $price,
                description = '$description'
            WHERE goodsid = $goodsid";
    return mysqli_query($db, $sql);
}
function deleteGood($db, $id)
{
    $goodsid = (int) $id;
    $sql = "DELETE FROM goods WHERE goodsid = $goodsid";
    return mysqli_query($db, $sql);
}
//Обробка додавання категорії, збереження та видалення товарів
if (isset($_POST['add_category'])) {
    if (!empty(trim($_POST['catname']))) {
        if (addCategory($db, $_POST['catname'])) {
            $statusMessage = "Нову категорію успішно додано до БД.";
        } else {
            $errorMessage = "Помилка додавання категорії.";
        }
    }
}
if (isset($_POST['save_good'])) {
    $editId = (int) $_POST['goodsid'];
    $imagePath = trim($_POST['current_image']);
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadErr = '';
        $uploaded = uploadProductImage('image', $uploadErr);
        if ($uploaded !== false) {
            $imagePath = $uploaded;
        } else {
            $errorMessage = $uploadErr;
        }
    }
    if ($errorMessage === '') {
        if ($imagePath === '') {
            $imagePath = 'images/no-image.jpg';
        }
        if ($editId > 0) {
            if (updateGood($db, $editId, $_POST, $imagePath)) {
                $statusMessage = "Дані товару (ID: $editId) успішно оновлено в БД.";
            } else {
                $errorMessage = "Помилка оновлення запису в БД.";
            }
        } else {
            if (addGood($db, $_POST, $imagePath)) {
                $statusMessage = "Новий товар успішно додано до бази даних.";
            } else {
                $errorMessage = "Помилка додавання товару в БД.";
            }
        }
    }
}
if (isset($_GET['delete_id'])) {
    $delId = (int) $_GET['delete_id'];
    if (deleteGood($db, $delId)) {
        $statusMessage = "Запис (ID: $delId) видалено з бази даних.";
    } else {
        $errorMessage = "Помилка видалення запису.";
    }
}
//Вибірка даних для форми редагування та таблиці товарів
$editItem = null;
if (isset($_GET['edit_id'])) {
    $eId = (int) $_GET['edit_id'];
    $resEdit = mysqli_query($db, "SELECT * FROM goods WHERE goodsid = $eId");
    if ($resEdit && mysqli_num_rows($resEdit) > 0) {
        $editItem = mysqli_fetch_assoc($resEdit);
    }
}
$categoriesResult = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
$goodsResult = mysqli_query($db, "SELECT goods.*, categories.catname FROM goods JOIN categories ON goods.catid = categories.catid ORDER BY goods.goodsid");
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модуль адміністратора - Електронний каталог меблів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Шапка -->
    <header>
        <div class="container header-inner">
            <span class="logo">Панель адміністратора БД - Електронний каталог меблів</span>
            <nav>
                <ul>
                    <li><a href="catalog.php">Перейти на сайт</a></li>
                    <li><a href="logout.php">Вийти (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <h1>Модуль адміністратора бази даних</h1>
        <?php if ($statusMessage !== ''): ?>
            <div class="status-box"><?php echo $statusMessage; ?></div>
        <?php endif; ?>
        <?php if ($errorMessage !== ''): ?>
            <div class="warning-box" style="border-color: #c92a2a; color: #c92a2a;"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        <div class="admin-layout">
	    <!-- Форми додавання категорії та товару -->
            <div>
                <div class="box">
                    <h2>Додати категорію</h2>
                    <form action="admin.php" method="post">
                        <div class="form-row">
                            <label for="catname">Назва категорії:</label>
                            <input type="text" id="catname" name="catname" placeholder="Наприклад: Дитячі меблі" required>
                        </div>
                        <button type="submit" name="add_category" class="btn btn-secondary">Додати категорію</button>
                    </form>
                </div>
                <div class="box">
                    <h2><?php echo $editItem ? 'Редагувати товар (ID: ' . $editItem['goodsid'] . ')' : 'Додати товар'; ?></h2>
                    <form action="admin.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="goodsid" value="<?php echo $editItem ? $editItem['goodsid'] : 0; ?>">
                        <input type="hidden" name="current_image" value="<?php echo $editItem ? $editItem['image'] : ''; ?>">
                        <div class="form-row">
                            <label for="namemodel">Назва меблів:</label>
                            <input type="text" id="namemodel" name="namemodel" required value="<?php echo $editItem ? $editItem['namemodel'] : ''; ?>" placeholder="Наприклад: Диван кутовий Оскар">
                        </div>
                        <div class="form-row">
                            <label for="catid">Категорія:</label>
                            <select id="catid" name="catid">
                                <?php while ($cat = mysqli_fetch_assoc($categoriesResult)): ?>
                                    <option value="<?php echo $cat['catid']; ?>" <?php if ($editItem && $editItem['catid'] == $cat['catid']) echo 'selected'; ?>>
                                        <?php echo $cat['catname']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <label for="manufacturer">Виробник:</label>
                            <input type="text" id="manufacturer" name="manufacturer" required value="<?php echo $editItem ? $editItem['manufacturer'] : ''; ?>" placeholder="Blest">
                        </div>
                        <div class="form-row">
                            <label for="dimensions">Габарити (Ш×Г×В):</label>
                            <input type="text" id="dimensions" name="dimensions" required value="<?php echo $editItem ? $editItem['dimensions'] : ''; ?>" placeholder="220×150×85 см">
                        </div>
                        <div class="form-row">
                            <label for="material">Матеріал:</label>
                            <input type="text" id="material" name="material" required value="<?php echo $editItem ? $editItem['material'] : ''; ?>" placeholder="ДСП / Велюр">
                        </div>
                        <div class="form-row">
                            <label for="price">Ціна (грн):</label>
                            <input type="number" id="price" name="price" step="0.01" min="1" required value="<?php echo $editItem ? $editItem['price'] : ''; ?>" placeholder="12500">
                        </div>
                        <div class="form-row">
                            <label for="image">Зображення товару (файл):</label>
                            <input type="file" id="image" name="image" <?php if (!$editItem) echo 'required'; ?>>
                            <?php if ($editItem && $editItem['image'] !== ''): ?>
                                <div class="product-meta" style="margin-top: 4px;">Поточне фото: <?php echo $editItem['image']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-row">
                            <label for="description">Опис товару:</label>
                            <textarea id="description" name="description" rows="3" required placeholder="Короткий опис характеристик..."><?php echo $editItem ? $editItem['description'] : ''; ?></textarea>
                        </div>
                        <button type="submit" name="save_good" class="btn">Зберегти</button>
                        <?php if ($editItem): ?>
                            <a href="admin.php" class="btn btn-secondary">Скасувати</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
	    <!-- Таблиця товарів БД -->
            <div class="box" style="overflow-x: auto;">
                <h2>Перелік товарів у БД таблиця goods</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Фото</th>
                            <th>Назва</th>
                            <th>Категорія</th>
                            <th>Виробник</th>
                            <th>Ціна</th>
                            <th>Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($goodsResult)): ?>
                            <tr>
                                <td><?php echo $row['goodsid']; ?></td>
                                <td><?php echo $row['image']; ?></td>
                                <td><?php echo $row['namemodel']; ?></td>
                                <td><?php echo $row['catname']; ?></td>
                                <td><?php echo $row['manufacturer']; ?></td>
                                <td><?php echo $row['price']; ?> грн</td>
                                <td style="white-space: nowrap;">
                                    <a href="admin.php?edit_id=<?php echo $row['goodsid']; ?>" class="btn btn-small">Ред.</a>
                                    <a href="admin.php?delete_id=<?php echo $row['goodsid']; ?>" class="btn btn-danger" onclick="return confirm('Видалити запис із бази даних?');">Вид.</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <!-- Футер -->
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
</body>
</html>