
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];
$message = "";

/* Add product to cart */

if (isset($_POST["add_to_cart"])) {

    $product_id = (int)$_POST["product_id"];
    $quantity = max(1, (int)$_POST["quantity"]);

    // Check product stock
    $stmt = $pdo->prepare("
        SELECT id, stock
        FROM products
        WHERE id = ? AND status = 'approved'
    ");

    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {

        $message = "Product not available.";

    } else {

        // Check existing cart quantity
        $stmt = $pdo->prepare("
            SELECT id, quantity
            FROM cart
            WHERE customer_id = ? AND product_id = ?
        ");

        $stmt->execute([$customer_id, $product_id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        $current_quantity = $existing ? (int)$existing["quantity"] : 0;
        $new_quantity = $current_quantity + $quantity;
        $available_stock = (int)$product["stock"];

        if ($new_quantity > $available_stock) {

            $message = "Sorry! Only " . $available_stock .
                       " products are available. Your cart already has " .
                       $current_quantity . ".";

        } else {

            if ($existing) {

                $stmt = $pdo->prepare("
                    UPDATE cart
                    SET quantity = ?
                    WHERE id = ? AND customer_id = ?
                ");

                $stmt->execute([
                    $new_quantity,
                    $existing["id"],
                    $customer_id
                ]);

            } else {

                $stmt = $pdo->prepare("
                    INSERT INTO cart (customer_id, product_id, quantity)
                    VALUES (?, ?, ?)
                ");

                $stmt->execute([
                    $customer_id,
                    $product_id,
                    $quantity
                ]);
            }

            $message = "Product added to cart successfully.";
        }
    }
}

/* Remove product */

if (isset($_GET["remove"])) {

    $cart_id = (int)$_GET["remove"];

    $stmt = $pdo->prepare("
        DELETE FROM cart
        WHERE id = ? AND customer_id = ?
    ");

    $stmt->execute([$cart_id, $customer_id]);

    header("Location: cart.php");
    exit;
}

/* Get cart */

$stmt = $pdo->prepare("
    SELECT
        cart.id AS cart_id,
        cart.quantity,
        products.id AS product_id,
        products.product_name,
        products.price,
        products.image,
        products.stock
    FROM cart
    INNER JOIN products ON cart.product_id = products.id
    WHERE cart.customer_id = ?
");

$stmt->execute([$customer_id]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
$stock_problem = false;

foreach ($cart_items as $item) {

    $total += $item["price"] * $item["quantity"];

    if ($item["quantity"] > $item["stock"] || $item["stock"] <= 0) {
        $stock_problem = true;
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>My Cart - MyShop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .customer-header {
            background: #2563eb;
            padding: 14px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-size: 15px;
        }

        .customer-container {
            max-width: 750px;
            margin: 30px auto;
            padding: 15px;
        }

        h1 {
            font-size: 25px;
        }

        .cart-item {
            background: white;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 7px;
            display: flex;
            gap: 18px;
            align-items: center;
            border: 1px solid #ddd;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border: 1px solid #eee;
        }

        .cart-item h3 {
            margin: 0 0 8px;
        }

        .cart-item p {
            margin: 5px 0;
            font-size: 14px;
        }

        .cart-item a {
            color: #dc2626;
            text-decoration: none;
        }

        .total {
            text-align: right;
            margin: 20px 0;
        }

        .shop-button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .message {
            background: #fff3cd;
            color: #856404;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .stock-warning {
            color: #dc2626;
            font-weight: bold;
            font-size: 13px;
        }

        .empty-cart {
            background: white;
            padding: 25px;
            border-radius: 7px;
            text-align: center;
        }

        .disabled-button {
            display: inline-block;
            background: #999;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {

            .customer-header {
                flex-direction: column;
                gap: 12px;
            }

            nav a {
                margin: 0 6px;
                font-size: 13px;
            }

            .cart-item {
                align-items: flex-start;
            }

            .cart-item img {
                width: 80px;
                height: 80px;
            }
        }

    </style>

</head>

<body>

<header class="customer-header">

    <a href="dashboard.php" class="brand">myshop</a>

    <nav>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <a href="../logout.php">Logout</a>
    </nav>

</header>

<div class="customer-container">

    <h1>My Cart</h1>

    <?php if ($message != ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (count($cart_items) == 0): ?>

        <div class="empty-cart">
            <h3>Your cart is empty.</h3>

            <a class="shop-button" href="products.php">
                Continue Shopping
            </a>
        </div>

    <?php else: ?>

        <?php foreach ($cart_items as $item): ?>

            <div class="cart-item">

                <?php if (!empty($item["image"])): ?>

                    <img
                        src="../uploads/products/<?php echo htmlspecialchars($item["image"]); ?>"
                        alt="Product"
                    >

                <?php endif; ?>

                <div>

                    <h3>
                        <?php echo htmlspecialchars($item["product_name"]); ?>
                    </h3>

                    <p>
                        Price: ₹<?php echo number_format($item["price"], 2); ?>
                    </p>

                    <p>
                        Quantity: <?php echo (int)$item["quantity"]; ?>
                    </p>

                    <p>
                        Available Stock: <?php echo (int)$item["stock"]; ?>
                    </p>

                    <p>
                        Subtotal:
                        ₹<?php echo number_format(
                            $item["price"] * $item["quantity"], 2
                        ); ?>
                    </p>

                    <?php if ($item["quantity"] > $item["stock"] || $item["stock"] <= 0): ?>

                        <p class="stock-warning">
                            Stock is insufficient. Remove this item and add it again.
                        </p>

                    <?php endif; ?>

                    <a href="cart.php?remove=<?php echo (int)$item["cart_id"]; ?>"
                       onclick="return confirm('Remove this product?');">
                        Remove
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

        <h2 class="total">
            Total: ₹<?php echo number_format($total, 2); ?>
        </h2>

        <?php if ($stock_problem): ?>

            <p class="stock-warning">
                Please fix the stock issue before checkout.
            </p>

            <span class="disabled-button">
                Proceed to Checkout
            </span>

        <?php else: ?>

            <a class="shop-button" href="checkout.php">
                Proceed to Checkout
            </a>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
