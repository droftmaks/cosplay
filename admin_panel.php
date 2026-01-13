<?php
include 'db.php';
session_start();

// Проверка доступа
if (!isset($_SESSION['user_id']) || $_SESSION['status'] !== 'admin') {
    die('Ошибка: доступ запрещен. Только для администраторов.');
}

// Добавление товара
if (isset($_POST['add_product'])) {
    // Получаем данные из формы
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_img = $_FILES['product_img'];

    // Получаем имя файла изображения
    $img_name = basename($product_img['name']);
    $target_dir = 'img/'; // Папка для хранения изображений
    $target_file = $target_dir . $img_name; // Путь до файла

    // Проверяем, если файл успешно загружен
    if (move_uploaded_file($product_img['tmp_name'], $target_file)) {
        // Вставка нового товара в базу данных с путем к изображению
        $stmt = $pdo->prepare("INSERT INTO products (product_name, product_price, product_img) VALUES (?, ?, ?)");
        if ($stmt->execute([$product_name, $product_price, $target_file])) {
            echo "Товар добавлен успешно!";
        } else {
            echo "Ошибка добавления товара.";
        }
    } else {
        echo "Ошибка загрузки изображения.";
    }
}

// Изменение статуса заказа
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status_id = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE orders SET id_status = ? WHERE id_order = ?");
    if ($stmt->execute([$status_id, $order_id])) {
        echo "Статус заказа обновлен!";
    } else {
        echo "Ошибка обновления статуса.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
<?php include 'header.inc'; ?>
<div class="container">
    <h2 class="my-4">Админ панель</h2>

    <!-- Форма добавления товара -->
    <h3>Добавить новый товар</h3>
    <form action="admin_panel.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="product_name" class="form-label">Название товара</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>
        <div class="mb-3">
            <label for="product_price" class="form-label">Цена</label>
            <input type="number" class="form-control" id="product_price" name="product_price" required>
        </div>
        <div class="mb-3">
            <label for="product_img" class="form-label">Изображение товара</label>
            <input type="file" class="form-control" id="product_img" name="product_img" required>
        </div>
        <button type="submit" class="btn btn-primary" name="add_product">Добавить товар</button>
    </form>

    <!-- Форма изменения статуса заказа -->
    <h3>Изменить статус заказа</h3>
    <form action="admin_panel.php" method="POST">
        <div class="mb-3">
            <label for="order_id" class="form-label">Выберите заказ</label>
            <select class="form-select" id="order_id" name="order_id" required>
                <?php
                // Получаем все заказы из базы данных
                $stmt = $pdo->prepare("SELECT id_order FROM orders");
                $stmt->execute();
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($orders as $order) {
                    echo "<option value=\"" . $order['id_order'] . "\">Заказ №" . $order['id_order'] . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Выберите новый статус</label>
            <select class="form-select" id="status" name="status" required>
                <?php
                // Получаем статусы из базы данных
                $stmt = $pdo->prepare("SELECT id_status, status_name FROM status");
                $stmt->execute();
                $statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($statuses as $status) {
                    echo "<option value=\"" . $status['id_status'] . "\">" . $status['status_name'] . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" name="update_status">Изменить статус</button>
    </form>
</div>
<footer class="text-center text-light py-3 bg-dark">
        <?php include 'footer.inc'; ?>
        <p>&copy; 2025 COOLCo$pLaY</p>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
