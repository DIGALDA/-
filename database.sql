-- database.sql
CREATE DATABASE IF NOT EXISTS sprint_street;
USE sprint_street;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблица брендов
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица категорий
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица продуктов
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    brand_id INT,
    category_id INT,
    gender ENUM('male', 'female', 'unisex') DEFAULT 'unisex',
    featured BOOLEAN DEFAULT FALSE,
    in_stock BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Таблица изображений продуктов
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    image_url VARCHAR(500) NOT NULL,
    is_main BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Таблица размеров продуктов
CREATE TABLE product_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    size DECIMAL(4,1) NOT NULL,
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_product_size (product_id, size)
);

-- Таблица адресов пользователей
CREATE TABLE user_addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    address_name VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Россия',
    city VARCHAR(100) NOT NULL,
    street VARCHAR(255) NOT NULL,
    house VARCHAR(20) NOT NULL,
    apartment VARCHAR(20),
    zip_code VARCHAR(20),
    phone VARCHAR(20),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Таблица заказов
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Таблица элементов заказа
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    size DECIMAL(4,1) NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Вставка начальных данных
INSERT INTO brands (name, description) VALUES
('Nike', 'Американская компания, производитель спортивной одежды и обуви'),
('Adidas', 'Немецкий производитель спортивной одежды и обуви'),
('New Balance', 'Американская компания по производству спортивной обуви'),
('Puma', 'Немецкий производитель спортивной одежды и обуви'),
('Reebok', 'Американский производитель спортивной одежды и обуви');

INSERT INTO categories (name, description) VALUES
('Кроссовки', 'Спортивная и повседневная обувь'),
('Беговые', 'Обувь для бега и тренировок'),
('Баскетбольные', 'Обувь для баскетбола'),
('Повседневные', 'Повседневная обувь для города');

-- Вставка тестовых продуктов
INSERT INTO products (name, description, price, brand_id, category_id, gender, featured) VALUES
('Adidas Sambae', 'Кроссовки Adidas Sambae сочетают в себе стиль и комфорт', 16799.00, 2, 1, 'male', TRUE),
('Nike Air Force 1 ''07', 'Культовые кроссовки Nike Air Force 1 ''07', 21999.00, 1, 4, 'unisex', TRUE),
('New Balance 740', 'Кроссовки New Balance 740 сочетают классический стиль и современные технологии', 19999.00, 3, 1, 'unisex', TRUE),
('Nike Full Force Low', 'Кроссовки Nike Full Force Low сочетают баскетбольное наследие', 18499.00, 1, 3, 'female', FALSE),
('Adidas Superstar', 'Культовые кроссовки Adidas Superstar', 15999.00, 2, 4, 'unisex', FALSE);

-- Вставка размеров для продуктов
INSERT INTO product_sizes (product_id, size, quantity) VALUES
(1, 37.0, 5), (1, 38.0, 8), (1, 39.0, 10), (1, 40.0, 7), (1, 41.0, 6),
(2, 38.0, 12), (2, 39.0, 15), (2, 40.0, 10), (2, 41.0, 8), (2, 42.0, 5),
(3, 37.0, 7), (3, 38.0, 9), (3, 39.0, 11), (3, 40.0, 8), (3, 41.0, 6);

-- Вставка изображений продуктов
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(1, './img/SAMBAE1.webp', TRUE),
(1, './img/SAMBAE2.webp', FALSE),
(1, './img/SAMBAE3.webp', FALSE),
(2, './img/Air Force 1 07-1.webp', TRUE),
(2, './img/Air Force 1 07-2.webp', FALSE),
(2, './img/Air Force 1 07-3.webp', FALSE);