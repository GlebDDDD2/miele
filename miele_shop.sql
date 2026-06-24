CREATE TABLE products (
    id INT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    category VARCHAR(100)
);

INSERT INTO products (id, name, price, description, image, category) VALUES
(1, 'Miele WWD120 WCS', 340000, 'Надёжная стиральная машина для ежедневного использования.', 'img/washer1.jpg', 'стиральные машины'),
(2, 'Miele WWE860WPS', 566700, 'Современная модель с большим количеством программ.', 'img/washer2.jpg', 'стиральные машины'),
(3, 'Miele WQ 1200 WPS', 288000, 'Премиальная техника с интеллектуальным управлением.', 'img/washer3.jpg', 'стиральные машины'),
(4, 'Miele H 7262 BP', 562000, 'Встраиваемый духовой шкаф с современными функциями.', 'img/oven1.jpg', 'духовые шкафы'),
(5, 'Miele H 7860 BPX', 471000, 'Премиальная духовка с сенсорным управлением.', 'img/oven2.jpg', 'духовые шкафы'),
(6, 'Miele H 2465 BP', 421000, 'Надёжная модель с функцией конвекции.', 'img/oven3.jpg', 'духовые шкафы'),
(7, 'Miele KM 6520 FL', 311000, 'Индукционная панель с быстрым нагревом.', 'img/cooktop1.jpg', 'варочные панели'),
(8, 'Miele KM 7001 FR', 271000, 'Современная варочная панель для кухни.', 'img/cooktop2.jpg', 'варочные панели'),
(9, 'Miele KM 7464 FR', 665500, 'Премиальная модель с сенсорным управлением.', 'img/cooktop3.jpg', 'варочные панели');

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    product_name VARCHAR(255),
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    address TEXT,
    comment TEXT,
    status ENUM('новый', 'в обработке', 'отправлен', 'завершен') DEFAULT 'новый',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);