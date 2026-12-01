
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];

if (!isset($_GET["id"]) || !ctype_digit((string)$_GET["id"])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND customer_id = ?");
$stmt->execute([$order_id, $customer_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

$stmt = $pdo->prepare("
    SELECT order_items.quantity, order_items.price,
           products.product_name
    FROM order_items
    INNER JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Report - MyShop</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1efff;
    margin: 0;
    color: #333;
}

header {
    background: #6545d5;
    padding: 15px 7%;
    display: flex;
    justify-content: space-between;
}

header a {
    color: white;
    text-decoration: none;
    margin-left: 12px;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    margin: 0;
}

.report {
    background: white;
    width: 90%;
    max-width: 480px;
    margin: 30px auto;
    padding: 22px;
    border-radius: 8px;
    border-top: 4px solid #6545d5;
}

.report h2 {
    color: #6545d5;
    text-align: center;
    margin: 5px 0 18px;
}

.info {
    font-size: 14px;
    line-height: 1.9;
}

.info p {
    margin: 3px 0;
}

hr {
    border: 0;
    border-top: 1px solid #ddd;
    margin: 12px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

th, td {
    padding: 9px 4px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    color: #6545d5;
}

.amount {
    background: #eeeaff;
    padding: 12px;
    display: flex;
    justify-content: space-between;
    color: #5435bd;
    font-weight: bold;
    margin-top: 15px;
    border-radius: 5px;
}

.status {
    color: #08734e;
    background: #d1fae5;
    padding: 4px 8px;
    border-radius: 4px;
}

.back {
    display: block;
    width: fit-content;
    margin: 20px auto 0;
    background: #6545d5;
    color: white;
    padding: 9px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
}

@media(max-width: 450px) {
    header {
        padding: 14px;
        flex-wrap: wrap;
        gap: 12px;
    }

    header a {
        margin-left: 5px;
        font-size: 13px;
    }

    .report {
        padding: 15px;
    }
}
</style>
</head>

<body>

<header>
    <a href="dashboard.php" class="logo">myshop</a>
    <nav>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">Orders</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="report">

    <h2>Order Receipt</h2>

    <div class="info">
        <p><strong>Order ID:</strong> #<?php echo (int)$order["id"]; ?></p>

        <p><strong>Date:</strong>
            <?php echo htmlspecialchars($order["order_date"] ?? "N/A"); ?>
        </p>

        <p><strong>Status:</strong>
            <span class="status">
                <?php echo htmlspecialchars($order["status"] ?? "Unknown"); ?>
            </span>
        </p>

        <p><strong>Payment:</strong>
            <?php echo htmlspecialchars($order["payment_method"] ?? "N/A"); ?>
        </p>

        <p><strong>Payment Status:</strong>
            <?php echo htmlspecialchars($order["payment_status"] ?? "N/A"); ?>
        </p>

        <p><strong>Address:</strong>
            <?php echo htmlspecialchars($order["address"] ?? "N/A"); ?>
        </p>
    </div>

    <hr>

    <h3 style="font-size:16px;">Purchased Products</h3>

    <table>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>

        <?php foreach ($items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item["product_name"]); ?></td>
            <td><?php echo (int)$item["quantity"]; ?></td>
            <td>₹<?php echo number_format((float)$item["price"], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="amount">
        <span>Grand Total</span>
        <span>₹<?php echo number_format((float)$order["total_amount"], 2); ?></span>
    </div>

    <a href="orders.php" class="back">← Back to Orders</a>

</div>

</body>
</html>
