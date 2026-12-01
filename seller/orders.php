
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] != "seller"
) {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$seller_id = (int) $_SESSION["user_id"];
$message = "";
$message_type = "";

/* Cancel Order */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_order"])) {

    $order_id = (int) ($_POST["order_id"] ?? 0);

    try {
        $check = $pdo->prepare("
            SELECT
                COUNT(DISTINCT CASE WHEN p.seller_id = ? THEN p.id END) AS own_products,
                COUNT(DISTINCT CASE WHEN p.seller_id != ? THEN p.id END) AS other_products
            FROM order_items oi
            INNER JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $check->execute([$seller_id, $seller_id, $order_id]);
        $result = $check->fetch(PDO::FETCH_ASSOC);

        $own_products = (int) $result["own_products"];
        $other_products = (int) $result["other_products"];

        if ($order_id <= 0 || $own_products === 0) {
            $message = "You are not authorized to cancel this order.";
            $message_type = "error";

        } elseif ($other_products > 0) {
            $message = "This order contains products from another seller. It cannot be cancelled completely from this page.";
            $message_type = "error";

        } else {
            $cancel = $pdo->prepare("
                UPDATE orders
                SET status = 'cancelled'
                WHERE id = ?
                AND status IN ('pending', 'confirmed')
            ");
            $cancel->execute([$order_id]);

            if ($cancel->rowCount() > 0) {
                $message = "Order #" . $order_id . " cancelled successfully.";
                $message_type = "success";
            } else {
                $message = "This order cannot be cancelled. It may already be cancelled, shipped, or delivered.";
                $message_type = "error";
            }
        }

    } catch (PDOException $e) {
        $message = "Unable to cancel the order. Please check your database settings.";
        $message_type = "error";
    }
}

/* Fetch Seller Orders */
$sql = "
    SELECT
        orders.id AS order_id,
        orders.total_amount,
        orders.address,
        orders.payment_method,
        orders.payment_status,
        orders.status,
        orders.order_date,
        order_items.quantity,
        order_items.price,
        products.product_name,
        users.name AS customer_name
    FROM order_items
    INNER JOIN orders
        ON order_items.order_id = orders.id
    INNER JOIN products
        ON order_items.product_id = products.id
    INNER JOIN users
        ON orders.customer_id = users.id
    WHERE products.seller_id = ?
    ORDER BY orders.order_date DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$seller_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Orders - MyShop</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

/* Header */
.header {
    height: 48px;
    display: flex;
    align-items: center;
    padding: 0 22px;
    background: white;
    box-shadow: 0 2px 8px #0001;
}

.brand {
    color: #2563eb;
    font-size: 23px;
    font-weight: bold;
    text-decoration: none;
}

/* Main Area */
.container {
    max-width: 1050px;
    margin: 13px auto;
    padding: 0 18px;
}

h1 {
    margin: 0 0 4px;
    font-size: 22px;
    color: #0f172a;
}

.subtitle {
    color: #64748b;
    font-size: 13px;
    margin: 0 0 12px;
}

/* Message */
.message {
    padding: 8px 11px;
    margin-bottom: 10px;
    border-radius: 5px;
    font-size: 13px;
    line-height: 1.4;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

/* Order Card */
.order-card {
    background: white;
    padding: 12px 16px;
    margin-bottom: 10px;
    border-radius: 8px;
    border-left: 4px solid #2563eb;
    box-shadow: 0 2px 7px #0000000a;
}

.order-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding-bottom: 8px;
    margin-bottom: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.order-heading h2 {
    margin: 0;
    font-size: 16px;
}

/* Details Grid */
.details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px 10px;
}

.detail {
    min-width: 0;
    padding: 7px 9px;
    border-radius: 5px;
    background: #f8fafc;
    overflow-wrap: anywhere;
}

.detail strong {
    display: block;
    margin-bottom: 3px;
    color: #64748b;
    font-size: 11px;
}

.detail span {
    font-size: 12px;
    line-height: 1.4;
}

/* Status */
.status {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 15px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: bold;
    text-transform: capitalize;
}

.status.cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

.status.delivered,
.status.paid {
    background: #dcfce7;
    color: #166534;
}

.status.shipped {
    background: #fef3c7;
    color: #92400e;
}

/* Cancel Button */
.cancel-btn {
    margin-top: 9px;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    background: #dc2626;
    color: white;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

.cancel-btn:hover {
    background: #991b1b;
}

/* Empty State */
.empty {
    background: white;
    text-align: center;
    padding: 22px 12px;
    border-radius: 8px;
    color: #64748b;
}

.empty h3 {
    margin: 0 0 6px;
    color: #334155;
}

.empty p {
    margin: 0;
    font-size: 13px;
}

/* Dashboard Link */
.back-btn {
    display: inline-block;
    margin-top: 2px;
    padding: 9px 14px;
    background: #2563eb;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.back-btn:hover {
    background: #1d4ed8;
}

/* Mobile */
@media (max-width: 600px) {
    .header {
        padding: 0 14px;
    }

    .container {
        margin: 12px auto;
        padding: 0 12px;
    }

    .order-card {
        padding: 11px;
    }

    .details {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<header class="header">
    <a href="dashboard.php" class="brand">myshop</a>
</header>

<main class="container">

    <h1>Customer Orders</h1>
    <p class="subtitle">View and manage orders for your products.</p>

    <?php if ($message !== ""): ?>
        <div class="message <?= htmlspecialchars($message_type) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (count($orders) === 0): ?>

        <div class="empty">
            <h3>No orders found</h3>
            <p>Customer orders for your products will appear here.</p>
        </div>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <section class="order-card">

                <div class="order-heading">
                    <h2>Order #<?= (int) $order["order_id"] ?></h2>

                    <span class="status <?= htmlspecialchars(strtolower($order["status"])) ?>">
                        <?= htmlspecialchars($order["status"]) ?>
                    </span>
                </div>

                <div class="details">

                    <div class="detail">
                        <strong>Product</strong>
                        <span><?= htmlspecialchars($order["product_name"]) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Customer</strong>
                        <span><?= htmlspecialchars($order["customer_name"]) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Quantity</strong>
                        <span><?= (int) $order["quantity"] ?></span>
                    </div>

                    <div class="detail">
                        <strong>Product Price</strong>
                        <span>₹<?= number_format((float) $order["price"], 2) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Payment Method</strong>
                        <span><?= htmlspecialchars($order["payment_method"] ?? "Not specified") ?></span>
                    </div>

                    <div class="detail">
                        <strong>Payment Status</strong>
                        <span><?= htmlspecialchars($order["payment_status"] ?? "Not specified") ?></span>
                    </div>

                    <div class="detail">
                        <strong>Order Date</strong>
                        <span><?= htmlspecialchars($order["order_date"]) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Delivery Address</strong>
                        <span><?= htmlspecialchars($order["address"]) ?></span>
                    </div>

                </div>

                <?php if (in_array($order["status"], ["pending", "confirmed"], true)): ?>

                    <form method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel Order #<?= (int) $order['order_id'] ?>?');">

                        <input type="hidden" name="order_id"
                               value="<?= (int) $order["order_id"] ?>">

                        <button type="submit" name="cancel_order" class="cancel-btn">
                            Cancel Order
                        </button>

                    </form>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">
        &larr; Back to Dashboard
    </a>

</main>

</body>
</html>
