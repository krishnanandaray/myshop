
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";


/* Dashboard Statistics */

$total_users = $pdo->query("
    SELECT COUNT(*) FROM users
")->fetchColumn();


$total_sellers = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'seller'
")->fetchColumn();


$total_customers = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'customer'
")->fetchColumn();


$total_products = $pdo->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();


$total_orders = $pdo->query("
    SELECT COUNT(*) FROM orders
")->fetchColumn();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard - MyShop</title>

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

    <h1>Admin Dashboard</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
    </p>


    <div class="dashboard-grid">


        <div class="admin-card">

            <h3>Total Users</h3>

            <p><?php echo $total_users; ?></p>

        </div>


        <div class="admin-card">

            <h3>Sellers</h3>

            <p><?php echo $total_sellers; ?></p>

        </div>


        <div class="admin-card">

            <h3>Customers</h3>

            <p><?php echo $total_customers; ?></p>

        </div>


        <div class="admin-card">

            <h3>Total Products</h3>

            <p><?php echo $total_products; ?></p>

        </div>


        <div class="admin-card">

            <h3>Total Orders</h3>

            <p><?php echo $total_orders; ?></p>

        </div>


    </div>

</div>


</body>
</html>
