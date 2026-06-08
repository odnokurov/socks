CREATE TABLE IF NOT EXISTS categories (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(150) NOT NULL,
description TEXT,
price DECIMAL(10,2) NOT NULL,
material VARCHAR(100),
category_id INT,
FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS variants (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT NOT NULL,
size VARCHAR(20) NOT NULL,
color VARCHAR(50) NOT NULL,
stock INT NOT NULL DEFAULT 0,
image VARCHAR(255),
FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Sample data
INSERT IGNORE INTO categories (name) VALUES
('Мужские'), ('Женские'), ('Детские'), ('Спортивные');

INSERT IGNORE INTO products (name, description, price, material, category_id) VALUES
('Классические носки', 'Удобные хлопковые носки', 299.99, 'Хлопок', 1),
('Пушистые теплые носки', 'Мягкие шерстяные носки', 399.99, 'Шерсть', 2),
('Носки с принтом', 'Веселые носки с рисунками', 249.99, 'Хлопок', 4);