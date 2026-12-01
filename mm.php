
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";


/* System Reports */

$total_users = $pdo->query("
    SELECT COUNT(*) FROM users
")->fetchColumn();


$total_products = $pdo->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();


$total_orders = $pdo->query("
    SELECT COUNT(*) FROM orders
")->fetchColumn();


$total_sales = $pdo->query("
    SELECT COALESCE(SUM(total_amount), 0)
    FROM orders
    WHERE status != 'cancelled'
")->fetchColumn();


$total_sellers = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'seller'
")->fetchColumn();


$total_customers = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'customer'
")->fetchColumn();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Reports - MyShop</title>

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

    <h1>System Reports</h1>


    <div class="report-grid">


        <div class="report-card">

            <h3>Total Users</h3>

            <p><?php echo $total_users; ?></p>

        </div>


        <div class="report-card">

            <h3>Total Sellers</h3>

            <p><?php echo $total_sellers; ?></p>

        </div>


        <div class="report-card">

            <h3>Total Customers</h3>

            <p><?php echo $total_customers; ?></p>

        </div>


        <div class="report-card">

            <h3>Total Products</h3>

            <p><?php echo $total_products; ?></p>

        </div>


        <div class="report-card">

            <h3>Total Orders</h3>

            <p><?php echo $total_orders; ?></p>

        </div>


        <div class="report-card">

            <h3>Total Sales</h3>

            <p>
                ₹<?php echo number_format($total_sales, 2); ?>
            </p>

        </div>


    </div>

</div>


</body>
</html>
