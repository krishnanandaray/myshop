<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$stmt = $pdo->query(
    "SELECT id, name, email, role, status, created_at
     FROM users
     ORDER BY id DESC"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users - MyShop</title>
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

    <h1>All Users</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
            </tr>

            <?php foreach ($users as $user): ?>

            <tr>

                <td><?php echo $user["id"]; ?></td>

                <td>
                    <?php echo htmlspecialchars($user["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </td>

                <td>
                    <?php echo ucfirst($user["role"]); ?>
                </td>

                <td>
                    <?php echo ucfirst($user["status"]); ?>
                </td>

                <td>
                    <?php echo $user["created_at"]; ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>