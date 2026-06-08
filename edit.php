<?php
require_once 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Неверный ID");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'SAVE') {
    $name        = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['name'])));
    $price       = (float)$_POST['price'];
    $material    = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['material'])));
    $description = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['description'])));
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : 'NULL';

    $errors = [];
    if (empty($name)) $errors[] = 'Название обязательно';
    if ($price <= 0) $errors[] = 'Цена должна быть больше 0';

    $image_path = $_POST['old_image'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    if (empty($errors)) {
        $query = "UPDATE products SET 
            name = '$name', 
            price = $price, 
            material = '$material', 
            description = '$description', 
            category_id = $category_id,
            image = '$image_path'
            WHERE id = $id";

        $res = mysqli_query($mysqli, $query);
        if ($res) {
            echo "<h2 style='color:green'>Товар обновлён!</h2>";
            echo "<p><a href='index.php'>← К списку</a></p>";
            exit;
        }
    } else {
        foreach ($errors as $error) echo "<p style='color:red'>$error</p>";
    }
}

// Получить текущий товар
$query = "SELECT * FROM products WHERE id = $id";
$res = mysqli_query($mysqli, $query);
$product = mysqli_fetch_assoc($res);
if (!$product) die("Товар не найден");

$categories_res = mysqli_query($mysqli, "SELECT id, name FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать товар</title>
    <style>
        form { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        label { display: block; margin: 15px 0 5px; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        input[type="submit"] { background: #2196F3; color: white; border: none; padding: 12px; cursor: pointer; }
    </style>
</head>
<body>
<h1>Редактировать товар</h1>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="old_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">

    <label>Название <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required></label>
    <label>Цена <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required></label>
    <label>Материал <input type="text" name="material" value="<?= htmlspecialchars($product['material'] ?? '') ?>"></label>

    <label>Категория
        <select name="category_id">
            <option value="">— Без категории —</option>
            <?php while ($cat = mysqli_fetch_assoc($categories_res)) : ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>Описание <textarea name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea></label>

    <?php if (!empty($product['image'])): ?>
        <p>Текущее фото: <img src="<?= htmlspecialchars($product['image']) ?>" style="max-width:200px;"></p>
    <?php endif; ?>
    <label>Новое фото <input type="file" name="image" accept="image/*"></label>

    <input type="submit" name="submit" value="SAVE">
</form>

<p><a href="index.php">← Отмена</a></p>
</body>
</html>