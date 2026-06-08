<?php
require_once 'db_connect.php';

// Удаление товара
if (isset($_GET['del']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "DELETE FROM products WHERE id = $id";  // Note: we'll adjust table names if needed
    $res = mysqli_query($mysqli, $query);
    if ($res && mysqli_affected_rows($mysqli) == 1) {
        echo "<h2 style='color:green'>Товар успешно удалён</h2>";
    }
}

// Получаем все товары
$query = "SELECT * FROM products ORDER BY id DESC";
$res = mysqli_query($mysqli, $query);
if (!$res) die(mysqli_error($mysqli));
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин носков</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .product-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 20px;
        }
        .del { color: red; text-decoration: none; font-weight: bold; }
        .edit { color: blue; text-decoration: none; font-weight: bold; }
        .add {
            display: inline-block;
            background: #5fbd5f;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        img { max-width: 120px; border-radius: 8px; }
    </style>
</head>
<body>
<h1>🧦 Магазин носков</h1>
<a class="add" href="add.php">+ Добавить новый товар</a>

<?php while ($row = mysqli_fetch_assoc($res)) : ?>
    <div class="product-card">
        <div class="product-info">
            <h2>
                <?= htmlspecialchars($row['name']) ?>
                <a class="edit" href="edit.php?id=<?= $row['id'] ?>">[ред.]</a>
                <a href="?del=1&id=<?= $row['id'] ?>" class="del" onclick="return confirm('Удалить товар и все его варианты?')"> [уд.]</a>
            </h2>
            <p><strong>Цена:</strong> <?= number_format($row['price'], 2) ?> ₽</p>
            <p><strong>Материал:</strong> <?= htmlspecialchars($row['material'] ?? '—') ?></p>
            <p><strong>Описание:</strong> <?= htmlspecialchars($row['description'] ?? 'Нет описания') ?></p>
            <a href="product.php?id=<?= $row['id'] ?>">Подробнее →</a>
        </div>
    </div>
<?php endwhile; ?>

</body>
</html>