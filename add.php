<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'ADD') {
    $name        = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['name'])));
    $price       = (float)$_POST['price'];
    $material    = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['material'])));
    $description = mysqli_real_escape_string($mysqli, strip_tags(trim($_POST['description'])));
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : 'NULL';

    $errors = [];
    if (empty($name)) $errors[] = 'Название обязательно';
    if ($price <= 0) $errors[] = 'Цена должна быть больше 0';

    // Загрузка главной фото
    $image_path = '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        } else {
            $errors[] = 'Ошибка загрузки фото';
        }
    }

    if (empty($errors)) {
        $query = "INSERT INTO products (name, price, material, description, category_id, image) 
                  VALUES ('$name', $price, '$material', '$description', $category_id, '$image_path')";

        $res = mysqli_query($mysqli, $query);
        if ($res && mysqli_affected_rows($mysqli) == 1) {
            $new_id = mysqli_insert_id($mysqli);
            echo "<h2 style='color:green'>Товар успешно добавлен! ID: $new_id</h2>";
            echo "<p><a href='index.php'>← Вернуться к списку</a></p>";
            exit;
        } else {
            echo "<h2>Ошибка: " . mysqli_error($mysqli) . "</h2>";
        }
    } else {
        foreach ($errors as $error) echo "<p style='color:red'>$error</p>";
    }
}

// Получаем категории
$categories_res = mysqli_query($mysqli, "SELECT id, name FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить товар</title>
    <style>
        form { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        label { display: block; margin: 15px 0 5px; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        input[type="submit"] { background: #5fbd5f; color: white; border: none; padding: 12px; cursor: pointer; }
    </style>
</head>
<body>
<h1>🧦 Добавить новый товар</h1>

<form method="post" enctype="multipart/form-data">
    <label>Название <input type="text" name="name" required></label>
    <label>Цена (руб) <input type="number" step="0.01" name="price" required></label>
    <label>Материал <input type="text" name="material"></label>

    <label>Категория
        <select name="category_id">
            <option value="">— Без категории —</option>
            <?php while ($cat = mysqli_fetch_assoc($categories_res)) : ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>Описание <textarea name="description" rows="4"></textarea></label>
    <label>Главное фото <input type="file" name="image" accept="image/*"></label>

    <input type="submit" name="submit" value="ADD">
</form>

<p><a href="index.php">← Назад</a></p>
</body>
</html>