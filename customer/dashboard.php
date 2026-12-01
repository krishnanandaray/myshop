
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$customer_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$total_orders = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard - MyShop</title>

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
            color: white;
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
            margin: 60px auto;
            padding: 20px;
        }

        .welcome-section {
            background: linear-gradient(120deg, #ffffff, #f0f4ff);
            padding: 40px;
            border-radius: 18px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(60, 60, 120, 0.08);
            border-left: 6px solid #7c3aed;
        }

        .welcome-section h1 {
            font-size: 32px;
            color: #4f35c7;
            margin-bottom: 15px;
        }

        .welcome-section p {
            color: #666;
            font-size: 16px;
            line-height: 1.7;
        }

        /* Dashboard Card */
        .dashboard-card {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            padding: 30px;
            width: 300px;
            max-width: 100%;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.25);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 30px;
        }

        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.35);
        }

        .dashboard-card h2 {
            font-size: 21px;
            margin-bottom: 20px;
        }

        .dashboard-card p {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .dashboard-card a {
            display: inline-block;
            background: white;
            color: #5b35d5;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .dashboard-card a:hover {
            background: #ffdf70;
            color: #333;
        }

        /* Shopping Button */
        .shop-button {
            display: inline-block;
            background: linear-gradient(90deg, #f97316, #ec4899);
            color: white;
            text-decoration: none;
            padding: 15px 28px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(236, 72, 153, 0.25);
            transition: 0.3s;
        }

        .shop-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.35);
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

            .welcome-section {
                padding: 25px;
            }

            .welcome-section h1 {
                font-size: 25px;
            }

            .dashboard-card {
                width: 100%;
            }

            .shop-button {
                text-align: center;
                width: 100%;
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

    <div class="welcome-section">
        <h1>
            Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
        </h1>

        <p>
            Welcome to MyShop. Find your favourite products,
            explore new items and place your order easily.
        </p>
    </div>

    <div class="dashboard-card">
        <h2> My Orders</h2>

        <p><?php echo $total_orders; ?></p>

        <a href="orders.php">View Orders →</a>
    </div>

    <a class="shop-button" href="products.php">
         Start Shopping
    </a>

</div>

</body>
</html>
