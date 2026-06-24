<?php
require_once 'db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
if ($product_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? 0;
    $product_name = $_POST['product_name'] ?? '';
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($customer_name && $phone && $product_id) {
        $stmt = $pdo->prepare("INSERT INTO orders (product_id, product_name, customer_name, phone, email, address, comment) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$product_id, $product_name, $customer_name, $phone, $email, $address, $comment]);
        $success = "✅ Заказ оформлен! Мы свяжемся с вами.";
    } else {
        $error = "⚠️ Заполните обязательные поля (имя и телефон).";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заказа</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-text">Miele</div>
        <nav>
            <a href="index.html">ГЛАВНАЯ</a>
            <a href="about.html">О КОМПАНИИ</a>
            <a href="contacts.html">КОНТАКТЫ</a>
            <a href="login.html">АККАУНТ</a>
        </nav>
    </header>

    <div class="page-content order-page">
        <h1>Оформление заказа</h1>

        <?php if (isset($success)): ?>
            <p style="color: green; font-weight: bold;"><?= htmlspecialchars($success) ?></p>
        <?php elseif (isset($error)): ?>
            <p style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($product): ?>
            <div style="display: flex; gap: 30px; align-items: center; margin-bottom: 30px; flex-wrap: wrap;">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width: 200px; border-radius: 10px;">
                <div>
                    <h2><?= htmlspecialchars($product['name']) ?></h2>
                    <p>Цена: <?= number_format($product['price'], 0, '.', ' ') ?> руб.</p>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                </div>
            </div>
        <?php else: ?>
            <p>Товар не найден.</p>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name'] ?? '') ?>">

            <label>Ваше имя *</label>
            <input type="text" name="customer_name" placeholder="Имя" required>

            <label>Телефон *</label>
            <input type="text" name="phone" placeholder="+7 (999) 123-45-67" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Ваш email">

            <label>Адрес доставки</label>
            <input type="text" name="address" placeholder="Город, улица, дом, квартира">

            <label>Комментарий</label>
            <textarea name="comment" rows="3" placeholder="Ваши пожелания"></textarea>

            <button type="submit">Оформить заказ</button>
        </form>
    </div>
</body>
</html>