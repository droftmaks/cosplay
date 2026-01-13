<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров - COOLCo$pLaY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
<?php include 'header.inc'; ?>
<?php
include 'db.php';



// Добавление товара в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id_product = (int)$_POST['id_product'];
    $id_user = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO cart (id_user, id_product) VALUES (:id_user, :id_product)");
    $stmt->execute(['id_user' => $id_user, 'id_product' => $id_product]);

    header('Location: catalog.php');
    exit;
}

// Получение всех товаров
$query = $pdo->query("SELECT * FROM products");
$products = $query->fetchAll(PDO::FETCH_ASSOC);
// Проверка, авторизован ли пользователь
$is_logged_in = isset($_SESSION['user_id']);
?>


<main class="container my-5">
    <h2 class="text-center text-light mb-4">Каталог товаров</h2>
    <?php if (empty($products)): ?>
        <p class="text-center text-danger">Каталог пуст.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($product['product_img']); ?>" alt="<?= htmlspecialchars($product['product_name']); ?>" class="product-image" style="width: 200px; height: 250px; object-fit: cover;">
                    <h3 class="product-name"><?= htmlspecialchars($product['product_name']); ?></h3>
                    <p class="product-price">Цена: <?= htmlspecialchars($product['product_price']); ?> руб.</p>
                    <?php if ($is_logged_in): ?>
                        <form method="POST" action="catalog.php">
                            <input type="hidden" name="id_product" value="<?= $product['id_product']; ?>">
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">Добавить в корзину</button>
                        </form>
                    <?php else: ?>
                        <p class="text-muted">Войдите, чтобы добавить в корзину</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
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
