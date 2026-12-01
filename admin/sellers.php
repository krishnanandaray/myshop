
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";


/* Block / Unblock Seller */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $seller_id = (int) $_POST["seller_id"];
    $action = $_POST["action"];

    if ($action == "block") {

        $stmt = $pdo->prepare("
            UPDATE users
            SET status = 'inactive'
            WHERE id = ? AND role = 'seller'
        ");

        $stmt->execute([$seller_id]);

    } elseif ($action == "unblock") {

        $stmt = $pdo->prepare("
            UPDATE users
            SET status = 'active'
            WHERE id = ? AND role = 'seller'
        ");

        $stmt->execute([$seller_id]);
    }

    header("Location: sellers.php");
    exit;
}


/* Get All Sellers */

$stmt = $pdo->query("
    SELECT
        users.id,
        users.name,
        users.email,
        users.status,
        users.created_at,
        COUNT(products.id) AS total_products

    FROM users

    LEFT JOIN products
    ON users.id = products.seller_id

    WHERE users.role = 'seller'

    GROUP BY users.id

    ORDER BY users.id DESC
");

$sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Sellers - MyShop</title>

    <link rel="stylesheet" href="../css/admin.css">

    <style>

        .seller-status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .active-status {
            background: #d4edda;
            color: #155724;
        }

        .inactive-status {
            background: #f8d7da;
            color: #721c24;
        }

        .block-btn,
        .unblock-btn {
            border: none;
            padding: 7px 14px;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }

        .block-btn {
            background: #dc3545;
        }

        .unblock-btn {
            background: #28a745;
        }

        .block-btn:hover {
            background: #b52a37;
        }

        .unblock-btn:hover {
            background: #218838;
        }

        .action-form {
            margin: 0;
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

    <h1>Seller Management</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Seller Name</th>
                <th>Email</th>
                <th>Total Products</th>
                <th>Status</th>
                <th>Action</th>
            </tr>


            <?php foreach ($sellers as $seller): ?>

            <tr>

                <td>
                    <?php echo $seller["id"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($seller["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($seller["email"]); ?>
                </td>

                <td>
                    <?php echo $seller["total_products"]; ?>
                </td>

                <td>

                    <?php if ($seller["status"] == "active"): ?>

                        <span class="seller-status active-status">
                            Active
                        </span>

                    <?php else: ?>

                        <span class="seller-status inactive-status">
                            Blocked
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <form method="post" class="action-form"
                          onsubmit="return confirm('Are you sure?');">

                        <input
                            type="hidden"
                            name="seller_id"
                            value="<?php echo $seller["id"]; ?>"
                        >

                        <?php if ($seller["status"] == "active"): ?>

                            <button
                                type="submit"
                                name="action"
                                value="block"
                                class="block-btn"
                            >
                                Block Seller
                            </button>

                        <?php else: ?>

                            <button
                                type="submit"
                                name="action"
                                value="unblock"
                                class="unblock-btn"
                            >
                                Unblock Seller
                            </button>

                        <?php endif; ?>

                    </form>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>


</body>
</html>
