
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("
    SELECT
        cart.quantity,
        products.product_name,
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
    header("Location: cart.php");
    exit;
}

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

    <title>Checkout - MyShop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        /* Blue Header */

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

        nav a:hover {
            text-decoration: underline;
        }

        /* Checkout */

        .customer-container {
            max-width: 650px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        h1 {
            font-size: 25px;
            color: #222;
        }

        h2 {
            font-size: 19px;
            margin-top: 22px;
        }

        .order-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .total {
            text-align: right;
            color: #2563eb;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .warning {
            color: #dc2626;
            background: #fee2e2;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }

        @media (max-width: 600px) {

            .customer-header {
                flex-direction: column;
                gap: 12px;
                padding: 12px;
            }

            nav a {
                margin: 0 6px;
                font-size: 13px;
            }

            .customer-container {
                margin: 15px;
                padding: 15px;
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

    <h1>Checkout</h1>

    <h2>Order Summary</h2>

    <?php foreach ($cart_items as $item): ?>

        <div class="order-item">

            <?php echo htmlspecialchars($item["product_name"]); ?>

            × <?php echo (int)$item["quantity"]; ?>

            = ₹<?php echo number_format(
                $item["price"] * $item["quantity"], 2
            ); ?>

            <?php if ($item["quantity"] > $item["stock"] || $item["stock"] <= 0): ?>
                <p class="warning">Insufficient stock available.</p>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

    <h2 class="total">
        Total: ₹<?php echo number_format($total, 2); ?>
    </h2>

    <?php if ($stock_problem): ?>

        <p class="warning">
            Please update your cart. Some products have insufficient stock.
        </p>

        <a href="cart.php">Go Back to Cart</a>

    <?php else: ?>

        <form method="POST" action="place_order.php">

            <label>Delivery Address:</label>

            <textarea
                name="address"
                rows="4"
                required
                placeholder="Enter your full delivery address"
            ></textarea>

            <br><br>

            <label>Payment Method:</label>

            <select name="payment_method">
                <option value="Cash on Delivery">
                    Cash on Delivery
                </option>
            </select>

            <br><br>

            <button type="submit">
                Place Order
            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
