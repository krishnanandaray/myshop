
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

/* Block / Unblock Product */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = (int) $_POST["product_id"];
    $action = $_POST["action"];

    if ($action == "blocked") {

        $reason = trim($_POST["block_reason"] ?? "");

        if ($reason != "") {

            $stmt = $pdo->prepare("
                UPDATE products
                SET status = 'blocked', block_reason = ?
                WHERE id = ?
            ");

            $stmt->execute([$reason, $product_id]);
        }

    } elseif ($action == "approved") {

        $stmt = $pdo->prepare("
            UPDATE products
            SET status = 'approved', block_reason = NULL
            WHERE id = ? AND status = 'blocked'
        ");

        $stmt->execute([$product_id]);
    }

    header("Location: products.php");
    exit;
}


/* Get Products */

$stmt = $pdo->query("
    SELECT products.*,
           users.name AS seller_name
    FROM products
    JOIN users ON products.seller_id = users.id
    ORDER BY products.id DESC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Products - MyShop</title>

    <link rel="stylesheet" href="../css/admin.css">

    <style>

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .blocked {
            background: #f8d7da;
            color: #721c24;
        }

        .rejected {
            background: #e2e3e5;
            color: #383d41;
        }

        .block-btn,
        .unblock-btn {
            border: none;
            padding: 7px 13px;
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

        .reason-select {
            padding: 6px;
            margin-bottom: 5px;
            width: 130px;
        }

        .action-form {
            min-width: 140px;
        }

        .reason-text {
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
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

    <h1>Product Management</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product</th>
                <th>Seller</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($products as $product): ?>

            <tr>

                <td><?php echo $product["id"]; ?></td>

                <td>

                    <?php if (!empty($product["image"])): ?>

                        <img
                            src="../uploads/products/<?php echo htmlspecialchars($product["image"]); ?>"
                            class="product-image"
                            alt="Product"
                        >

                    <?php else: ?>

                        No Image

                    <?php endif; ?>

                </td>

                <td>
                    <?php echo htmlspecialchars($product["product_name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($product["seller_name"]); ?>
                </td>

                <td>
                    ₹<?php echo number_format($product["price"], 2); ?>
                </td>

                <td>
                    <?php echo $product["stock"]; ?>
                </td>

                <td>

                    <span class="status <?php echo htmlspecialchars($product["status"]); ?>">
                        <?php echo ucfirst($product["status"]); ?>
                    </span>

                    <?php if ($product["status"] == "blocked"): ?>

                        <div class="reason-text">
                            Reason:
                            <?php echo htmlspecialchars($product["block_reason"] ?? "Not specified"); ?>
                        </div>

                    <?php endif; ?>

                </td>

                <td>

                    <?php if ($product["status"] == "blocked"): ?>

                        <form method="post" class="action-form">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product["id"]; ?>"
                            >

                            <button
                                type="submit"
                                name="action"
                                value="approved"
                                class="unblock-btn"
                            >
                                Unblock
                            </button>

                        </form>

                    <?php elseif ($product["status"] == "approved"): ?>

                        <form method="post" class="action-form">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product["id"]; ?>"
                            >

                            <select name="block_reason" class="reason-select" required>

                                <option value="">Select Reason</option>
                                <option value="Illegal Product">Illegal Product</option>
                                <option value="Fake Product">Fake Product</option>
                                <option value="Duplicate Product">Duplicate Product</option>
                                <option value="Policy Violation">Policy Violation</option>
                                <option value="Other">Other</option>

                            </select>

                            <button
                                type="submit"
                                name="action"
                                value="blocked"
                                class="block-btn"
                            >
                                Block
                            </button>

                        </form>

                    <?php else: ?>

                        <span>Not Available</span>

                    <?php endif; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>
