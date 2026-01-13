<?php
include 'db.php';
session_start();

// Проверка, что пользователь авторизован
if (!isset($_SESSION['user_id'])) {
    die('Ошибка: пользователь не авторизован.');
}
$id_user = $_SESSION['user_id']; // Получаем id_user из сессии

// Получение заказов для текущего пользователя
try {
    $query = $pdo->prepare("
        SELECT orders.id_order, orders.adress, orders.payment, orders.shipping, orders.price, orders.id_status, order_produtcts.id_product
        FROM orders
        JOIN order_produtcts ON orders.id_order = order_produtcts.id_order
        WHERE orders.id_user = :id_user
    ");
    $query->execute(['id_user' => $id_user]);
    $orders = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Ошибка получения заказов: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заказы - COOLCo$pLaY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
<?php include 'header.inc'; ?>

<main class="container">
    <h2 class="text-center my-4">Мои заказы</h2>
    <div class="order-grid">
        <!-- Вывод заказов -->
        <?php if (empty($orders)): ?>
            <p class="text-center">У вас нет заказов.</p>
        <?php else: ?>
            <?php 
                // Группировка заказов по ID
                $grouped_orders = [];
                foreach ($orders as $order) {
                    $grouped_orders[$order['id_order']][] = $order;
                }
                // Вывод заказов
                foreach ($grouped_orders as $order_id => $order_items): 
            ?>
                <div class="order-card">
                    <h3 class="order-title">Заказ №<?= $order_id; ?></h3>
                    <div class="order-items">
                        <?php foreach ($order_items as $item): ?>
                            <div class="order-item">
                                <!-- Получение данных о товаре -->
                                <?php
                                $stmt = $pdo->prepare("SELECT product_name, product_img FROM products WHERE id_product = :id_product");
                                $stmt->execute(['id_product' => $item['id_product']]);
                                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                                ?>
                                <img src="<?= htmlspecialchars($product['product_img']); ?>" alt="<?= htmlspecialchars($product['product_name']); ?>" class="order-item-image">
                                <p class="order-item-name"><?= htmlspecialchars($product['product_name']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Вывод информации о заказе из таблицы orders -->
                    <p class="order-price"><strong>Сумма:</strong> <?= $item['price']; ?> руб.</p>
                    <p class="order-payment"><strong>Оплата:</strong> <?= $item['payment']; ?></p>
                    <p class="order-delivery"><strong>Доставка:</strong> <?= $item['shipping']; ?></p>
                    <p class="order-address"><strong>Адрес:</strong> <?= htmlspecialchars($item['adress']); ?></p>
                    <?php
                    $status_stmt = $pdo->prepare("SELECT status_name FROM status WHERE id_status = :id_status");
                    $status_stmt->execute(['id_status' => $item['id_status']]);
                    $status = $status_stmt->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <p class="order-status"><strong>Статус:</strong> 
                        <span class="status-<?= strtolower($status['status_name']); ?>"><?= htmlspecialchars($status['status_name']); ?></span>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<footer class="text-center text-light py-3 bg-dark">
    <?php include 'footer.inc'; ?>
    <p>&copy; 2025 COOLCo$pLaY</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
