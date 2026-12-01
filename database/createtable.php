
<?php

$host = "localhost";
$dbname = "myshop_db";
$username = "root";
$password = "";

try {

    // PDO Connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // USERS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'seller', 'customer') NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");


    // PRODUCTS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            seller_id INT NOT NULL,
            product_name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            image VARCHAR(255),
            stock INT DEFAULT 0,

            status ENUM(
                'pending',
                'approved',
                'rejected',
                'blocked'
            ) DEFAULT 'pending',

            block_reason VARCHAR(255) DEFAULT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            FOREIGN KEY (seller_id)
            REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        )
    ");


    // UPDATE EXISTING PRODUCTS TABLE
    // Add blocked status if table already exists

    $pdo->exec("
        ALTER TABLE products
        MODIFY status ENUM(
            'pending',
            'approved',
            'rejected',
            'blocked'
        ) DEFAULT 'pending'
    ");

    // Add block_reason column if it does not exist

    $stmt = $pdo->query("
        SHOW COLUMNS FROM products LIKE 'block_reason'
    ");

    if ($stmt->rowCount() == 0) {

        $pdo->exec("
            ALTER TABLE products
            ADD block_reason VARCHAR(255) DEFAULT NULL
        ");

    }


    // CART TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            FOREIGN KEY (customer_id)
            REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE,

            FOREIGN KEY (product_id)
            REFERENCES products(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE,

            UNIQUE KEY unique_cart_product (customer_id, product_id)
        )
    ");


    // ORDERS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT NOT NULL,
            total_amount DECIMAL(10,2) NOT NULL,
            address TEXT NOT NULL,
            payment_method VARCHAR(50) DEFAULT 'Cash on Delivery',

            payment_status ENUM(
                'pending',
                'paid',
                'failed'
            ) DEFAULT 'pending',

            status ENUM(
                'pending',
                'confirmed',
                'shipped',
                'delivered',
                'cancelled'
            ) DEFAULT 'pending',

            order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            FOREIGN KEY (customer_id)
            REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        )
    ");


    // ORDER ITEMS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,

            FOREIGN KEY (order_id)
            REFERENCES orders(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE,

            FOREIGN KEY (product_id)
            REFERENCES products(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        )
    ");


    // NOTIFICATIONS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            message TEXT NOT NULL,
            type VARCHAR(50) DEFAULT 'general',
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            FOREIGN KEY (user_id)
            REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        )
    ");


    echo "Database connected and all tables updated successfully!";

} catch (PDOException $e) {

    die("Database Error: " . $e->getMessage());

}

?>
