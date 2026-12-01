<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$stmt = $pdo->query(
    "SELECT orders.id,
            orders.total_amount,
            orders.address,
            orders.payment_method,
            orders.payment_status,
            orders.status,
            orders.order_date,
            users.name AS customer_name,
            users.email AS customer_email
     FROM orders
     JOIN users ON orders.customer_id = users.id
     ORDER BY orders.id DESC"
);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders - MyShop</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<header class="admin-header">

    <a href="dashboard.php" class="brand">myshop</a>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="sellers.php">Sellers</a>
        <a href="customers.php">Customers</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </nav>

</header>

<div class="admin-container">

    <h1>All Orders</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Payment Status</th>
                <th>Order Status</th>
                <th>Date</th>
            </tr>

            <?php foreach ($orders as $order): ?>

            <tr>

                <td>
                    #<?php echo $order["id"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($order["customer_name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($order["customer_email"]); ?>
                </td>

                <td>
                    ₹<?php echo number_format($order["total_amount"], 2); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($order["payment_method"]); ?>
                </td>

                <td>
                    <?php echo ucfirst($order["payment_status"]); ?>
                </td>

                <td>
                    <?php echo ucfirst($order["status"]); ?>
                </td>

                <td>
                    <?php echo $order["order_date"]; ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>