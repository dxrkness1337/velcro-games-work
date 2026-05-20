-- Create database
CREATE DATABASE IF NOT EXISTS velcro_games CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE velcro_games;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    stock INT DEFAULT 0,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert default admin user (password: admin123), реєстрація 2026
INSERT IGNORE INTO users (username, password, email, role, created_at) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@velcro.com', 'admin', '2026-03-12 10:00:00');

-- Insert sample products
INSERT IGNORE INTO products (name, description, price, image, category, stock) VALUES 
('Ігровий набір "Футбол"', 'Інтерактивна гра на липучках для розвитку моторики', 450.00, 'football.jpg', 'Спорт', 10),
('Навчальний набір "Алфавіт"', 'Літери на липучках для вивчення алфавіту', 320.00, 'alphabet.jpg', 'Навчання', 15),
('Ігровий набір "Тваринки"', 'Яскраві тваринки на липучках для малюків', 380.00, 'animals.jpg', 'Для дітей', 20),
('Конструктор "Місто"', 'Будівельні елементи на липучках', 550.00, 'city.jpg', 'Конструктори', 8),
('Набір "Фрукти та овочі"', 'Навчальний набір з продуктами', 290.00, 'fruits.jpg', 'Навчання', 25);

-- Demo orders (травень 2026) для адмін-панелі
INSERT IGNORE INTO orders (id, user_id, total_price, status, customer_name, customer_email, customer_phone, address, created_at) VALUES
(1, 1, 450.00, 'completed', 'Олена Коваленко', 'olena@example.com', '+380501112233', 'м. Полтава, Нова Пошта №3', '2026-05-17 17:43:00'),
(2, 1, 700.00, 'processing', 'Іван Петренко', 'ivan@example.com', '+380672223344', 'м. Полтава, вул. Соборності 12', '2026-05-16 14:20:00'),
(3, 1, 320.00, 'pending', 'Марія Шевченко', 'maria@example.com', '+380933334455', 'м. Полтава, Нова Пошта №7', '2026-05-15 11:05:00'),
(4, 1, 550.00, 'cancelled', 'Андрій Бондар', 'andriy@example.com', '+380504445566', 'м. Полтава, вул. Миру 5', '2026-05-14 09:30:00');

