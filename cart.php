<?php
// Подключение к базе данных
include 'db.php';
session_start();

// Проверка авторизации пользователя
if (!isset($_SESSION['user_id'])) {
    die('Ошибка: пользователь не авторизован.');
}
$id_user = $_SESSION['user_id']; // Получаем id_user из сессии

// Удаление товара из корзины
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $id_cart = (int)$_POST['id_cart'];

    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id_cart = :id_cart AND id_user = :id_user");
        $stmt->execute(['id_cart' => $id_cart, 'id_user' => $id_user]);

        header('Location: cart.php'); // Перезагрузка страницы
        exit;
    } catch (PDOException $e) {
        die('Ошибка удаления товара из корзины: ' . $e->getMessage());
    }
}

// Получение товаров в корзине для текущего пользователя
try {
    $query = $pdo->prepare("
        SELECT cart.id_cart, products.product_name, products.product_price, products.product_img, products.id_product
        FROM cart
        JOIN products ON cart.id_product = products.id_product
        WHERE cart.id_user = :id_user
    ");
    $query->execute(['id_user' => $id_user]);
    $cart_items = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Ошибка получения товаров из корзины: ' . $e->getMessage());
}

// Обработка оформления заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $payment = $_POST['payment_method'] ?? null;
    $shipping = $_POST['delivery_method'] ?? null;
    $address = $_POST['delivery_address'] ?? null;
    $total_price = array_sum(array_column($cart_items, 'product_price')); // Итоговая цена

    if ($payment && $shipping && $address) {
        try {
            // Вставка данных заказа
            $stmt = $pdo->prepare("
                INSERT INTO orders (id_status, adress, payment, shipping, price, id_user)
                VALUES (:id_status, :adress, :payment, :shipping, :price, :id_user)
            ");
            $stmt->execute([
                'id_status' => 1, // Статус "Новый заказ"
                'adress' => $address,
                'payment' => $payment,
                'shipping' => $shipping,
                'price' => $total_price,
                'id_user' => $id_user,
            ]);

            // Получение ID созданного заказа
            $id_order = $pdo->lastInsertId();

            // Вставка товаров в таблицу order_products
            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("
                    INSERT INTO order_produtcts (id_order, id_product)
                    VALUES (:id_order, :id_product)
                ");
                $stmt->execute([
                    'id_order' => $id_order,
                    'id_product' => $item['id_product'],
                ]);
            }

            // Очистка корзины
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id_user = :id_user");
            $stmt->execute(['id_user' => $id_user]);

            // Перенаправление на страницу подтверждения заказа
            header('Location: order.php');
            exit;
        } catch (PDOException $e) {
            die('Ошибка оформления заказа: ' . $e->getMessage());
        }
    } else {
        echo '<p class="text-danger">Пожалуйста, заполните все поля для оформления заказа.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - COOLCo$pLaY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
<?php include 'header.inc'; ?>

<main class="container">
    <h2 class="text-center my-4">Корзина</h2>

    <?php if (empty($cart_items)): ?>
        <p class="text-center">Ваша корзина пуста.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($cart_items as $item): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($item['product_img']); ?>" alt="<?= htmlspecialchars($item['product_name']); ?>" class="product-image" style="width: 200px; height: 250px; object-fit: cover;">
                    <h3 class="product-name"><?= htmlspecialchars($item['product_name']); ?></h3>
                    <p class="product-price">Цена: <?= htmlspecialchars($item['product_price']); ?> руб.</p>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="id_cart" value="<?= $item['id_cart']; ?>">
                        <button type="submit" name="remove_from_cart" class="btn btn-danger">Удалить</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="order-summary mt-5">
            <form method="POST" action="cart.php">
                <h3>Оформление заказа</h3>
                <h4>Итоговая цена: <?= array_sum(array_column($cart_items, 'product_price')); ?> руб.</h4>
                <div class="mb-3">
    <label for="payment-method" class="form-label">Выберите способ оплаты:</label>
    <select id="payment-method" name="payment_method" class="form-select" required>
        <option value="Банковская карта">Банковская карта</option>
        <option value="PayPal">PayPal</option>
        <option value="Наличные при доставке">Наличные при доставке</option>
    </select>
</div>

<div class="mb-3">
    <label for="delivery-method" class="form-label">Выберите способ доставки:</label>
    <select id="delivery-method" name="delivery_method" class="form-select" required>
        <option value="Курьер">Курьер</option>
        <option value="Самовывоз">Самовывоз</option>
        <option value="Почта">Почта</option>
    </select>
</div>

                <div class="mb-3">
                    <label for="delivery-address" class="form-label">Адрес доставки:</label>
                    <input type="text" id="delivery-address" name="delivery_address" class="form-control" placeholder="Введите адрес" required>
                </div>

                <button type="submit" name="place_order" class="btn btn-success mt-3">Оформить заказ</button>
            </form>
        </div>
    <?php endif; ?>
</main>

<footer class="text-center text-light py-3 bg-dark">
    <?php include 'footer.inc'; ?>
    <p>&copy; 2025 COOLCo$pLaY</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
