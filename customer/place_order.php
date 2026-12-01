<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: checkout.php");
    exit;
}

$address = trim($_POST["address"]);
$payment_method = $_POST["payment_method"];

if (empty($address)) {
    die("Address is required.");
}

try {

    $pdo->beginTransaction();

    /* Get cart */

    $stmt = $pdo->prepare("
        SELECT
            cart.product_id,
            cart.quantity,
            products.price,
            products.stock
        FROM cart

        INNER JOIN products
            ON cart.product_id = products.id

        WHERE cart.customer_id = ?
    ");

    $stmt->execute([$customer_id]);

    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($cart_items) == 0) {
        throw new Exception("Cart is empty.");
    }

    $total = 0;

    foreach ($cart_items as $item) {

        if ($item["quantity"] > $item["stock"]) {
            throw new Exception("Not enough stock available.");
        }

        $total += $item["price"] * $item["quantity"];
    }

    /* Create order */

    $stmt = $pdo->prepare("
        INSERT INTO orders
        (customer_id, total_amount, address, payment_method)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $customer_id,
        $total,
        $address,
        $payment_method
    ]);

    $order_id = $pdo->lastInsertId();

    /* Add order items */

    foreach ($cart_items as $item) {

        $stmt = $pdo->prepare("
            INSERT INTO order_items
            (order_id, product_id, quantity, price)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $order_id,
            $item["product_id"],
            $item["quantity"],
            $item["price"]
        ]);

        /* Reduce stock */

        $stmt = $pdo->prepare("
            UPDATE products
            SET stock = stock - ?
            WHERE id = ?
        ");

        $stmt->execute([
            $item["quantity"],
            $item["product_id"]
        ]);
    }

    /* Empty cart */

    $stmt = $pdo->prepare("
        DELETE FROM cart
        WHERE customer_id = ?
    ");

    $stmt->execute([$customer_id]);

    $pdo->commit();

    header("Location: order_details.php?id=" . $order_id);
    exit;

} catch (Exception $e) {

    $pdo->rollBack();

    die("Order failed: " . $e->getMessage());
}

?>