<?php
session_start();
require_once 'db.php';

$login = 'admin';
$password = 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'], $_POST['pass'])) {
    if ($_POST['login'] === $login && $_POST['pass'] === $password) {
        $_SESSION['admin'] = true;
    } else {
        $auth_error = 'Неверный логин или пароль';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (!isset($_SESSION['admin'])) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Вход в админку</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="login-container">
            <h2>Вход в админ-панель</h2>
            <?php if (isset($auth_error)) echo '<p style="color:red;">'.$auth_error.'</p>'; ?>
            <form method="POST">
                <input type="text" name="login" placeholder="Логин" required>
                <input type="password" name="pass" placeholder="Пароль" required>
                <button type="submit">Войти</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Обновление статуса
if (isset($_GET['update_status'], $_GET['order_id'], $_GET['status'])) {
    $order_id = (int)$_GET['order_id'];
    $status = $_GET['status'];
    $allowed = ['новый', 'в обработке', 'отправлен', 'завершен'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $order_id]);
        header('Location: admin.php');
        exit;
    }
}

// Удаление заказа
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .admin-table th { background: #eee; }
        .status-select { padding: 5px; }
        .logout-btn { display: inline-block; margin: 20px 0; background: #a00000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <header>
        <div class="logo-text">Miele</div>
        <nav>
            <a href="index.html">ГЛАВНАЯ</a>
            <a href="admin.php">АДМИН</a>
            <a href="admin.php?logout">ВЫЙТИ</a>
        </nav>
    </header>

    <div class="page-content">
        <h1>Заказы</h1>
        <a href="admin.php?logout" class="logout-btn">Выйти</a>

        <?php if (empty($orders)): ?>
            <p>Нет заказов.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Товар</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Email</th>
                        <th>Адрес</th>
                        <th>Комментарий</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['product_name']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                        <td><?= htmlspecialchars($order['email']) ?></td>
                        <td><?= htmlspecialchars($order['address']) ?></td>
                        <td><?= htmlspecialchars($order['comment']) ?></td>
                        <td>
                            <form method="GET" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="новый" <?= $order['status']=='новый'?'selected':'' ?>>новый</option>
                                    <option value="в обработке" <?= $order['status']=='в обработке'?'selected':'' ?>>в обработке</option>
                                    <option value="отправлен" <?= $order['status']=='отправлен'?'selected':'' ?>>отправлен</option>
                                    <option value="завершен" <?= $order['status']=='завершен'?'selected':'' ?>>завершен</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="admin.php?delete=<?= $order['id'] ?>" onclick="return confirm('Удалить заказ?')">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>