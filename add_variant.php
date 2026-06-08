<?php
require_once 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Неверный ID");

$query = "SELECT * FROM products WHERE id = $id";
$res = mysqli_query($mysqli, $query);
$product = mysqli_fetch_assoc($res);
if (!$product) die("Товар не найден");

// Получить варианты
$variants_res = mysqli_query($mysqli, "SELECT * FROM variants WHERE product_id = $id");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .variant { border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 6px; }
        img { max-width: 300px; }
    </style>
</head>
<body>
<h1><?= htmlspecialchars($product['name']) ?></h1>
<p><strong>Цена:</strong> <?= number_format($product['price'], 2) ?> ₽</p>
<p><strong>Материал:</strong> <?= htmlspecialchars($product['material'] ?? '—') ?></p>
<p><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

<?php if (!empty($product['image'])): ?>
    <img src="<?= htmlspecialchars($product['image']) ?>" alt="Главное фото"><br><br>
<?php endif; ?>

<h2>Варианты (размер / цвет / остаток)</h2>

<?php if (mysqli_num_rows($variants_res) > 0): ?>
    <?php while ($v = mysqli_fetch_assoc($variants_res)) : ?>
        <div class="variant">
            <?php if (!empty($v['image'])): ?>
                <img src="<?= htmlspecialchars($v['image']) ?>" style="max-width:150px;"><br>
            <?php endif; ?>
            <strong>Размер:</strong> <?= htmlspecialchars($v['size']) ?> |
            <strong>Цвет:</strong> <?= htmlspecialchars($v['color']) ?> |
            <strong>В наличии:</strong> <?= $v['stock'] ?> шт.
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Варианты пока не добавлены.</p>
<?php endif; ?>

<p><a href="index.php">← К списку товаров</a> | <a href="edit.php?id=<?= $id ?>">Редактировать товар</a></p>
</body>
</html>