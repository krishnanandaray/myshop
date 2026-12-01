<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$stmt = $pdo->query(
    "SELECT id, name, email, status, created_at
     FROM users
     WHERE role='customer'
     ORDER BY id DESC"
);

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers - MyShop</title>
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

    <h1>All Customers</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Joined</th>
            </tr>

            <?php foreach ($customers as $customer): ?>

            <tr>

                <td><?php echo $customer["id"]; ?></td>

                <td>
                    <?php echo htmlspecialchars($customer["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer["email"]); ?>
                </td>

                <td>
                    <?php echo ucfirst($customer["status"]); ?>
                </td>

                <td>
                    <?php echo $customer["created_at"]; ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>