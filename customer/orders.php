
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE customer_id = ?
    ORDER BY order_date DESC
");

$stmt->execute([$customer_id]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders - MyShop</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef2ff, #fdf2f8);
            min-height: 100vh;
            color: #333;
        }

        /* Header */
        .customer-header {
            background: linear-gradient(90deg, #6c3ce9, #4338ca);
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(67, 56, 202, 0.25);
        }

        .brand {
            color: white;
            font-size: 30px;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .customer-header nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .customer-header nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 15px;
        }

        .customer-header nav a:hover {
            background: white;
            color: #5634d5;
        }

        /* Main Container */
        .customer-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .page-heading {
            color: #4f35c7;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .page-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* Orders Grid */
        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        /* Order Card */
        .order-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e8e5f5;
            border-top: 5px solid #7c3aed;
            box-shadow: 0 6px 20px rgba(60, 60, 120, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.16);
        }

        .order-card h3 {
            color: #4f35c7;
            font-size: 21px;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .order-info {
            margin-bottom: 14px;
            padding: 12px;
            background: #f8f7ff;
            border-radius: 8px;
            font-size: 15px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .order-total {
            color: #059669;
            font-weight: bold;
            font-size: 19px;
        }

        .order-date {
            color: #666;
            font-size: 14px;
        }

        /* Status Badges */
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
            overflow-wrap: anywhere;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-shipped {
            background: #ede9fe;
            color: #6d28d9;
        }

        .status-delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-default {
            background: #e5e7eb;
            color: #374151;
        }

        /* View Order Button */
        .view-order {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 13px;
            border-radius: 9px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            background: linear-gradient(90deg, #7c3aed, #4f46e5);
            transition: 0.3s;
        }

        .view-order:hover {
            background: linear-gradient(90deg, #ec4899, #f97316);
        }

        /* Empty Orders */
        .empty-orders {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(60, 60, 120, 0.08);
        }

        .empty-orders h2 {
            color: #6d3bd1;
            margin-bottom: 12px;
        }

        .empty-orders p {
            color: #666;
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .shop-button {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(90deg, #f97316, #ec4899);
            color: white;
            padding: 13px 22px;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.3s;
        }

        .shop-button:hover {
            transform: translateY(-2px);
        }

        /* Mobile Responsive */
        @media (max-width: 600px) {
            .customer-header {
                padding: 18px 5%;
                flex-direction: column;
                align-items: flex-start;
            }

            .customer-header nav {
                gap: 5px;
            }

            .customer-header nav a {
                padding: 9px;
                font-size: 13px;
            }

            .customer-container {
                margin: 25px auto;
                padding: 15px;
            }

            .page-heading {
                font-size: 27px;
            }

            .orders-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .order-card {
                padding: 20px;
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

    <h1 class="page-heading"> My Orders</h1>

    <p class="page-description">
        Track your orders and check their latest status here.
    </p>

    <?php if (count($orders) == 0): ?>

        <div class="empty-orders">

            <h2>No Orders Yet!</h2>

            <p>
                You have not placed any orders yet.
                Start shopping and your orders will appear here.
            </p>

            <a href="products.php" class="shop-button">
                🛒 Start Shopping
            </a>

        </div>

    <?php else: ?>

        <div class="orders-grid">

            <?php foreach ($orders as $order): ?>

                <?php
                    $status = strtolower(trim($order["status"] ?? ""));

                    $status_class = "status-default";

                    if ($status === "pending") {
                        $status_class = "status-pending";
                    } elseif (in_array($status, ["processing", "confirmed"])) {
                        $status_class = "status-processing";
                    } elseif (in_array($status, ["shipped", "out_for_delivery"])) {
                        $status_class = "status-shipped";
                    } elseif ($status === "delivered") {
                        $status_class = "status-delivered";
                    } elseif ($status === "cancelled") {
                        $status_class = "status-cancelled";
                    }
                ?>

                <div class="order-card">

                    <h3>
                        Order #<?php echo (int)$order["id"]; ?>
                    </h3>

                    <div class="order-info">
                        <span class="order-total">
                            Total: ₹<?php echo number_format((float)$order["total_amount"], 2); ?>
                        </span>
                    </div>

                    <div class="order-info">
                        <strong>Status:</strong>

                        <span class="status <?php echo $status_class; ?>">
                            <?php echo htmlspecialchars($order["status"] ?? "Unknown"); ?>
                        </span>
                    </div>

                    <div class="order-info order-date">
                        <strong>Order Date:</strong><br>

                        <?php
                            echo !empty($order["order_date"])
                                ? htmlspecialchars($order["order_date"])
                                : "Not available";
                        ?>
                    </div>

                    <a
                        href="order_details.php?id=<?php echo (int)$order["id"]; ?>"
                        class="view-order"
                    >
                        View Order Details →
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
