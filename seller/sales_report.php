
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "seller") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$seller_id = $_SESSION["user_id"];

/* Total Products Sold */
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(oi.quantity), 0)
    FROM order_items oi
    INNER JOIN products p ON oi.product_id = p.id
    INNER JOIN orders o ON oi.order_id = o.id
    WHERE p.seller_id = ?
    AND o.status != 'cancelled'
");
$stmt->execute([$seller_id]);
$total_sold = $stmt->fetchColumn();

/* Total Sales */
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(oi.quantity * oi.price), 0)
    FROM order_items oi
    INNER JOIN products p ON oi.product_id = p.id
    INNER JOIN orders o ON oi.order_id = o.id
    WHERE p.seller_id = ?
    AND o.status != 'cancelled'
");
$stmt->execute([$seller_id]);
$total_sales = $stmt->fetchColumn();

/* Total Orders */
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT o.id)
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    INNER JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = ?
    AND o.status != 'cancelled'
");
$stmt->execute([$seller_id]);
$total_orders = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sales Report - MyShop</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        /* Header */
        .header {
            width: 100%;
            background: #ffffff;
            padding: 16px 22px;
            box-shadow: 0 2px 10px #0001;
        }

        .brand {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
        }

        /* Main Container */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            color: #1e293b;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        /* Report Cards */
        .report-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .report-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
            transition: transform 0.2s ease;
        }

        

        .orders-card {
            border-top: 5px solid #3b82f6;
        }

        .products-card {
            border-top: 5px solid #10b981;
        }

        .sales-card {
            border-top: 5px solid #8b5cf6;
        }

        .report-card h3 {
            color: #64748b;
            font-size: 16px;
            margin: 0 0 22px;
        }

        .report-card .number {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .orders-card .number {
            color: #2563eb;
        }

        .products-card .number {
            color: #059669;
        }

        .sales-card .number {
            color: #7c3aed;
        }

        .description {
            margin-top: 12px;
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
        }

        /* Back Button */
        .back-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 22px;
            background: #0ea5e9;
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            border-radius: 7px;
            transition: background 0.2s ease;
        }

        .back-btn:hover {
            background: #0369a1;
        }

        /* Responsive Design */
        @media (max-width: 700px) {
            .container {
                margin: 25px auto;
                padding: 0 15px;
            }

            .report-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            h1 {
                font-size: 25px;
            }

            .report-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <a href="dashboard.php" class="brand">myshop</a>
    </header>

    <main class="container">

        <h1>Sales Report</h1>
        <p class="subtitle">Check your store's sales performance.</p>

        <div class="report-grid">

            <div class="report-card orders-card">
                <h3>Total Orders</h3>
                <p class="number"><?php echo (int)$total_orders; ?></p>
                <div class="description">
                    Orders containing your products
                </div>
            </div>

            <div class="report-card products-card">
                <h3>Total Products Sold</h3>
                <p class="number"><?php echo (int)$total_sold; ?></p>
                <div class="description">
                    Quantity in non-cancelled orders
                </div>
            </div>

            <div class="report-card sales-card">
                <h3>Total Sales</h3>
                <p class="number">₹<?php echo number_format((float)$total_sales, 2); ?></p>
                <div class="description">
                    Sales value, not net profit
                </div>
            </div>

        </div>

        <a href="dashboard.php" class="back-btn">
            &larr; Back to Dashboard
        </a>

    </main>

</body>
</html>
