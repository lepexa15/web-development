<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат додавання товару - Електронний каталог меблів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-inner">
            <span class="logo">Панель адміністратора БД</span>
        </div>
    </header>
    <main class="container">
        <div class="box">
            <h1>Результат додавання товару у каталог</h1>
            <?php
            $catalog = array(
                array(
                    "id" => 1,
                    "name" => "Диван розкладний «Марсель»",
                    "category" => "М'які меблі",
                    "manufacturer" => "Blest",
                    "dimensions" => "230×105×88 см",
                    "material" => "Каркас дерево, оббивка рогожка",
                    "price" => 16800,
                    "image" => "images/divan.jpg",
                    "description" => "Зручний диван із механізмом трансформації та нішею для білизни."
                ),
                array(
                    "id" => 2,
                    "name" => "Шафа-купе «Лофт-2»",
                    "category" => "Корпусні меблі",
                    "manufacturer" => "GERBOR",
                    "dimensions" => "180×60×220 см",
                    "material" => "Ламінована ДСП 16 мм",
                    "price" => 11400,
                    "image" => "images/shafa.jpg",
                    "description" => "Містка дводверна шафа-купе зі штангою для одягу та відділенням із полицями."
                )
            );
            if (isset($_POST["submit"])) {
                $new_product = array(
                    "id" => count($catalog) + 1,
                    "name" => $_POST["name"],
                    "category" => $_POST["category"],
                    "manufacturer" => $_POST["manufacturer"],
                    "dimensions" => $_POST["dimensions"],
                    "material" => $_POST["material"],
                    "price" => $_POST["price"],
                    "image" => $_POST["image"],
                    "description" => $_POST["description"]
                );
                $catalog[] = $new_product;
                echo "<div class='status-box'>Новий товар успішно додано до каталогу!</div>";
                echo "<p>Назва: " . $new_product["name"] . "<br>";
                echo "Категорія: " . $new_product["category"] . "<br>";
                echo "Виробник: " . $new_product["manufacturer"] . "<br>";
                echo "Габарити: " . $new_product["dimensions"] . "<br>";
                echo "Матеріал: " . $new_product["material"] . "<br>";
                echo "Ціна: " . $new_product["price"] . " грн<br>";
                echo "Зображення: " . $new_product["image"] . "<br>";
                echo "Опис: " . $new_product["description"] . "</p><br>";
                echo "<h3>Оновлений перелік товарів у каталозі:</h3>";
                echo "<table class='data-table'>";
                echo "<tr><th>ID</th><th>Назва</th><th>Категорія</th><th>Виробник</th><th>Габарити</th><th>Матеріал</th><th>Ціна</th></tr>";
                foreach ($catalog as $item) {
                    echo "<tr>";
                    echo "<td>" . $item["id"] . "</td>";
                    echo "<td>" . $item["name"] . "</td>";
                    echo "<td>" . $item["category"] . "</td>";
                    echo "<td>" . $item["manufacturer"] . "</td>";
                    echo "<td>" . $item["dimensions"] . "</td>";
                    echo "<td>" . $item["material"] . "</td>";
                    echo "<td>" . $item["price"] . " грн</td>";
                    echo "</tr>";
                }
                echo "</table><br>";
                echo "<h3>Дані доданого товару у PHP-масиві:</h3>";
                echo "<pre>";
                print_r($new_product);
                echo "</pre>";
            }
            ?>
            <br>
            <a href="admin.html" class="btn btn-small">Назад до форми</a>
        </div>
    </main>
    <footer>
        <div class="container">
            Курсова робота з дисципліни "Web-програмування та web-дизайн" - Варіант 8
        </div>
    </footer>
</body>
</html>
