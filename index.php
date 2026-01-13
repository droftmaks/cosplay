<?php
session_start();
include 'db.php'; // Подключение к базе данных

$error = null; // Для хранения сообщений об ошибках

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password']; // Пароль из формы

    try {
        // Поиск пользователя по email
        $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        // Проверяем, существует ли пользователь и совпадает ли пароль
        if ($user && password_verify($password, $user['password'])) {
            // Успешный вход
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['status'] = $user['status']; // Сохраняем статус пользователя
            
            // Перенаправление в каталог
            header("Location: catalog.php");
            exit;
        } else {
            // Ошибка авторизации
            $error = "Неверный email или пароль.";
        }
    } catch (PDOException $e) {
        // Обработка ошибки подключения к базе
        $error = "Произошла ошибка при обработке запроса. Попробуйте позже.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - COOLCo$pLaY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
    <h1>Если интересен домен пиши dumasovmaks@gmail.com</h1>
    <?php include 'header.inc'; ?>
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center text-light mb-4">Вход</h2>
                <!-- Отображение ошибки -->
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" class="p-4 border rounded-3 bg-dark text-light">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Введите ваш email" 
                            value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                            required
                        >
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль:</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Введите ваш пароль" 
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Войти</button>
                </form>
            </div>
        </div>
    </main>
    <footer class="text-center text-light py-3 bg-dark fixed-bottom">
        <?php include 'footer.inc'; ?>
        <p>&copy; 2025 COOLCo$pLaY</p>
    </footer>
</body>
</html>
