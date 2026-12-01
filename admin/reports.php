<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$total_sellers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='seller'")->fetchColumn();

$total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();

$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

$total_sales = $pdo->query("
    SELECT COALESCE(SUM(total_amount), 0)
    FROM orders
    WHERE status != 'cancelled'
")->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Reports - MyShop</title>
    <link rel="stylesheet" href="../css/admin.css">

    <style>

        .report-box {
            background: white;
            padding: 20px;
            max-width: 750px;
            margin: 25px auto;
            border: 1px solid #ddd;
        }

        .report-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-box th,
        .report-box td {
            padding: 11px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .report-box th {
            background: #f2f2f2;
        }

    </style>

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

    <div class="report-box">

        <h2>MyShop - System Report</h2>

        <table>

            <tr>
                <th>Description</th>
                <th>Total</th>
            </tr>

            <tr>
                <td>Total Users</td>
                <td><?php echo $total_users; ?></td>
            </tr>

            <tr>
                <td>Total Sellers</td>
                <td><?php echo $total_sellers; ?></td>
            </tr>

            <tr>
                <td>Total Customers</td>
                <td><?php echo $total_customers; ?></td>
            </tr>

            <tr>
                <td>Total Products</td>
                <td><?php echo $total_products; ?></td>
            </tr>

            <tr>
                <td>Total Orders</td>
                <td><?php echo $total_orders; ?></td>
            </tr>

            <tr>
                <td>Total Sales</td>
                <td>₹<?php echo number_format($total_sales, 2); ?></td>
            </tr>

        </table>

    </div>

</div>

</body>
</html>