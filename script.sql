CREATE DATABASE shop_db;
use shop_db;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCRMENT,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    amount DECIMAL(10,2),
    paid BOOLEAN,

    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE order_items (
    order_id INT,
    product_id INT,
    quantity INT,

    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO users (name) VALUES
('Ahmed'),
('Sara'),
('Yassine');

INSERT INTO orders (user_id, amount, paid) VALUES
(1, 200.50, true),
(1, 150.00, true),
(2, 300.00, false),
(3, 120.00, true);

INSERT INTO products (name) VALUES
('Laptop'),
('Mouse'),
('Keyboard');

INSERT INTO order_items (order_id, product_id, quantity) VALUES
(1, 1, 1),
(1, 2, 2),
(2, 3, 1),
(3, 2, 1),
(4, 1, 1);