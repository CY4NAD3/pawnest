-- PawNest database (CSC 3215 final term)
-- Run this once in the SQL tab of phpMyAdmin (or import the file).
-- Every demo account has the password:  PawNest123

CREATE DATABASE IF NOT EXISTS pawnest CHARACTER SET utf8mb4;
USE pawnest;

DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20)  NOT NULL DEFAULT '',
    gender        VARCHAR(10)  NOT NULL DEFAULT '',
    address       VARCHAR(255) NOT NULL DEFAULT '',
    role          ENUM('customer','seller','rider','admin') NOT NULL DEFAULT 'customer',
    status        ENUM('active','blocked') NOT NULL DEFAULT 'active',
    delivery_area VARCHAR(50)  NOT NULL DEFAULT '',
    vehicle       VARCHAR(20)  NOT NULL DEFAULT '',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(35) NOT NULL UNIQUE,
    type        ENUM('pet','supply') NOT NULL,
    description VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE products (
    product_id  INT AUTO_INCREMENT PRIMARY KEY,
    seller_id   INT NOT NULL,
    category_id INT NOT NULL,
    name        VARCHAR(60) NOT NULL,
    breed       VARCHAR(60) NOT NULL DEFAULT '',
    age_months  INT NULL,
    price       INT NOT NULL,
    stock       INT NOT NULL DEFAULT 1,
    description VARCHAR(255) NOT NULL DEFAULT '',
    image       VARCHAR(255) NOT NULL DEFAULT '',
    status      ENUM('pending','approved','rejected','removed') NOT NULL DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id)   REFERENCES users(user_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE cart_items (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    product_id   INT NOT NULL,
    quantity     INT NOT NULL DEFAULT 1,
    UNIQUE (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(user_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

CREATE TABLE orders (
    order_id         INT AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT NOT NULL,
    rider_id         INT NULL,
    delivery_type    ENUM('home','pickup') NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    total_amount     INT NOT NULL,
    status           ENUM('pending','processing','ready','picked_up','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delivered_at     DATETIME NULL,
    FOREIGN KEY (customer_id) REFERENCES users(user_id),
    FOREIGN KEY (rider_id)    REFERENCES users(user_id)
) AUTO_INCREMENT = 1051;

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    product_id    INT NOT NULL,
    quantity      INT NOT NULL,
    unit_price    INT NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

CREATE TABLE password_resets (
    reset_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- ---------- sample data ----------

INSERT INTO users (user_id, name, email, password_hash, phone, gender, address, role, delivery_area, vehicle) VALUES
(1,'Administrator','admin@pawnest.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01700000001','Other','PawNest Office, Dhaka','admin','',''),
(2,'Tanvir Hasan','tanvir@example.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01711111112','Male','Mohammadpur, Dhaka','seller','',''),
(3,'Pet House','pethouse@example.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01711111113','Other','Gulshan 2, Dhaka','seller','',''),
(4,'Ayesha Rahman','ayesha@example.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01711111114','Female','Dhanmondi, Dhaka','customer','',''),
(5,'Nusrat Jahan','nusrat@example.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01711111115','Female','Uttara, Dhaka','customer','',''),
(6,'Sakib Hasan','sakib@email.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01700000000','Male','Mirpur 10, Dhaka','rider','Mirpur','Bike'),
(7,'Rafi Ahmed','rafi@example.com','$2y$10$1IAF2MVYosoQ5T9bnfpPBOTLcMhwrly9BOnxfNlpIerarK5/kt0x.','01711111117','Male','Banani, Dhaka','rider','Uttara','Bicycle');

INSERT INTO categories (category_id, name, type, description) VALUES
(1,'Dogs','pet','Puppies and adult dogs'),
(2,'Cats','pet','Kittens and adult cats'),
(3,'Food','supply','Pet food'),
(4,'Accessories','supply','Toys and accessories');

INSERT INTO products (product_id, seller_id, category_id, name, breed, age_months, price, stock, description, image, status) VALUES
(1,2,1,'Golden Pup','Golden Retriever',3,25000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-golden.svg','approved'),
(2,2,1,'Snowy','Samoyed',2,30000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-white.svg','approved'),
(3,2,1,'Rocky','Labrador',4,15000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-golden.svg','approved'),
(4,2,1,'Bella','Husky',3,22000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-white.svg','approved'),
(5,2,1,'Coco','Beagle',5,12000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-golden.svg','approved'),
(6,2,1,'Max','Pug',2,14500,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-white.svg','approved'),
(7,2,1,'Buddy','Labrador',36,18000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-golden.svg','approved'),
(8,2,1,'Duke','German Shepherd',48,20000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-white.svg','approved'),
(9,2,1,'Daisy','Beagle',24,9000,2,'Healthy and vaccinated','PawNest_Assets/mascots/dog-golden.svg','approved'),
(10,2,2,'Misty','Persian cat',4,18000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-grey.svg','approved'),
(11,2,2,'Ginger','Tabby cat',5,9000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-orange.svg','approved'),
(12,2,2,'Luna','Siamese',3,15000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-grey.svg','approved'),
(13,2,2,'Oreo','British Shorthair',4,20000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-grey.svg','approved'),
(14,2,2,'Tiger','Bengal',6,25000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-orange.svg','approved'),
(15,2,2,'Simba','Tabby cat',3,12000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-orange.svg','approved'),
(16,2,2,'Shadow','Russian Blue',24,12000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-grey.svg','approved'),
(17,2,2,'Mimi','Persian cat',36,10000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-grey.svg','approved'),
(18,2,2,'Leo','Maine Coon',24,28000,2,'Healthy and vaccinated','PawNest_Assets/mascots/cat-orange.svg','approved'),
(19,3,3,'Premium Dog Food 5kg','',NULL,2400,20,'Chicken & rice','PawNest_Assets/products/dog-food-bag.svg','approved'),
(20,3,3,'Cat Food 2kg','',NULL,1500,20,'Tuna flavour','PawNest_Assets/products/dog-food-bag.svg','approved'),
(21,3,3,'Puppy Food 1kg','',NULL,900,20,'Milk & chicken','PawNest_Assets/products/dog-food-bag.svg','approved'),
(22,3,4,'Chew Ball Set','',NULL,450,20,'Pack of 3','PawNest_Assets/products/toy-ball.svg','approved'),
(23,3,4,'Cat Tree','',NULL,6500,20,'Two levels','PawNest_Assets/products/toy-ball.svg','approved'),
(24,3,4,'Rubber Toy Ball','',NULL,300,20,'Bouncy, for dogs','PawNest_Assets/products/toy-ball.svg','approved'),
(25,2,4,'Cat Scratching Post','',NULL,1200,20,'Sisal rope post','PawNest_Assets/products/toy-ball.svg','approved'),
(26,2,1,'Golden Retriever Puppy','Golden Retriever',2,25000,1,'Waiting for admin approval','PawNest_Assets/mascots/dog-golden.svg','pending'),
(27,3,3,'Premium Cat Food','',NULL,1800,20,'Salmon and rice','PawNest_Assets/products/dog-food-bag.svg','pending');

INSERT INTO orders (order_id, customer_id, rider_id, delivery_type, delivery_address, total_amount, status, created_at, delivered_at) VALUES
(1033,4,6,'home','Uttara 7, Dhaka',15100,'delivered','2026-11-15 18:10:00','2026-11-15 18:10:00'),
(1035,5,6,'home','Banani, Dhaka',1900,'delivered',NOW() - INTERVAL 29 HOUR,NOW() - INTERVAL 28 HOUR),
(1037,4,6,'home','Dhanmondi 27, Dhaka',9100,'delivered',NOW() - INTERVAL 27 HOUR,NOW() - INTERVAL 26 HOUR),
(1038,5,6,'home','Mirpur 2, Dhaka',2500,'delivered',NOW() - INTERVAL 1 DAY,NOW() - INTERVAL 1 DAY),
(1040,5,6,'home','Mohakhali, Dhaka',550,'delivered',NOW() - INTERVAL 5 HOUR,NOW() - INTERVAL 2 HOUR),
(1041,4,6,'home','Gulshan 1, Dhaka',22100,'delivered',NOW() - INTERVAL 6 HOUR,NOW() - INTERVAL 1 HOUR),
(1043,4,6,'home','Mirpur 10, Dhaka',25100,'out_for_delivery',NOW() - INTERVAL 3 HOUR,NULL),
(1046,5,6,'home','Dhanmondi 27, Dhaka',2800,'picked_up',NOW() - INTERVAL 3 HOUR,NULL),
(1047,4,6,'home','Uttara 7, Dhaka',18100,'ready',NOW() - INTERVAL 2 HOUR,NULL),
(1048,5,6,'home','Banani, Dhaka',6600,'ready',NOW() - INTERVAL 1 HOUR,NULL),
(1049,4,NULL,'home','Dhanmondi 8, Dhaka',9100,'pending',NOW(),NULL),
(1050,5,NULL,'pickup','Shop pickup',1500,'pending',NOW(),NULL);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1033,3,1,15000),
(1035,20,1,1500),
(1035,24,1,300),
(1037,11,1,9000),
(1038,19,1,2400),
(1040,22,1,450),
(1041,4,1,22000),
(1043,1,1,25000),
(1046,19,1,2400),
(1046,24,1,300),
(1047,10,1,18000),
(1048,23,1,6500),
(1049,11,1,9000),
(1050,20,1,1500);
