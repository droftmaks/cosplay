<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div class="container">
        <h1 class="text-center">COOLCo$pLaY</h1>
        <nav class="nav justify-content-center">
            <a class="nav-link text-light" href="catalog.php">Каталог</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Если пользователь вошел -->
                <a class="nav-link text-light" href="cart.php">Корзина</a>
                <a class="nav-link text-light" href="order.php">Мои заказы</a>
                <?php if (isset($_SESSION['status']) && $_SESSION['status'] === 'admin'): ?>
                    <!-- Ссылка на админ-панель только для администраторов -->
                    <a class="nav-link text-light" href="admin_panel.php">Админ-панель</a>
                <?php endif; ?>
                <a class="nav-link text-light" href="out.php">Выход</a>
            <?php else: ?>
                <!-- Если пользователь не вошел -->
                <a class="nav-link text-light" href="index.php">Вход</a>
                <a class="nav-link text-light" href="reg.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
