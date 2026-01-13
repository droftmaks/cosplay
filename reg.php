<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Хэшируем пароль

    // Проверка на уникальность email
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $query->execute(['email' => $email]);
    $existingUser = $query->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        $error = "Этот email уже зарегистрирован. Попробуйте другой.";
    } else {
        // Запись нового пользователя со статусом "user"
        $query = $pdo->prepare("INSERT INTO users (email, password, status) VALUES (:email, :password, :status)");
        $query->execute([
            'email' => $email,
            'password' => $password,
            'status' => 'user' // Устанавливаем статус "user"
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - COOLCo$pLaY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
    <?php include 'header.inc'; ?>
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center text-light mb-4">Регистрация</h2>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST" class="p-4 border rounded-3 bg-dark text-light">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Введите ваш email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль:</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Зарегистрироваться</button>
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
