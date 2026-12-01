
<?php

session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["user_role"] ?? "") != "seller"
) {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$seller_id = $_SESSION["user_id"];

/* Total Products */
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM products WHERE seller_id = ?"
);

$stmt->execute([$seller_id]);

$total_products = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seller Dashboard - MyShop</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            color: #263238;
        }

        /* Header */

        .header {
            background-color: #172554;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #facc15;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-right h2 {
            font-size: 21px;
        }

        .logout {
            background-color: #ef4444;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .logout:hover {
            background-color: #b91c1c;
        }

        /* Main Container */

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        /* Welcome Section */

        .welcome {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #2563eb;
            box-shadow: 0 3px 10px #0000000d;
        }

        .welcome h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
        }

        /* Product Overview */

        .section-title {
            margin-bottom: 18px;
            color: #172554;
        }

        .stats {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            padding: 25px;
            border-radius: 10px;
            color: white;
            background-color: #2563eb;
            box-shadow: 0 4px 10px #00000012;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 32px;
            font-weight: bold;
        }

        /* Navigation Menu */

        .menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .menu a {
            display: block;
            padding: 22px;
            text-align: center;
            text-decoration: none;
            color: white;
            font-size: 17px;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }

        .menu a:hover {
            transform: translateY(-3px);
            opacity: 0.88;
        }

        .add {
            background-color: #7c3aed;
        }

        .manage {
            background-color: #0891b2;
        }

        .orders {
            background-color: #db2777;
        }

        .reports {
            background-color: #475569;
        }

        /* Footer */

        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 14px;
        }

        /* Responsive Design */

        @media (max-width: 650px) {

            .header {
                padding: 18px;
            }

            .header-right {
                flex-wrap: wrap;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .container {
                margin-top: 20px;
            }

        }

    </style>

</head>

<body>

    <!-- Header -->

    <div class="header">

        <a href="dashboard.php" class="logo">MyShop</a>

        <div class="header-right">

            <h2>Seller Dashboard</h2>

            <a href="../logout.php" class="logout">
                Logout
            </a>

        </div>

    </div>


    <!-- Main Content -->

    <div class="container">

        <!-- Welcome Section -->

        <div class="welcome">

            <h1>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
            </h1>

            <p>
                Manage your products, orders and sales from here.
            </p>

        </div>


        <!-- Product Overview -->

        <h2 class="section-title">Product Overview</h2>

        <div class="stats">

            <div class="card">

                <h3>Total Products</h3>

                <p>
                    <?php echo $total_products; ?>
                </p>

            </div>

        </div>


        <!-- Navigation Menu -->

        <h2 class="section-title">Manage Your Shop</h2>

        <div class="menu">

            <a href="add_product.php" class="add">
                + Add Product
            </a>

            <a href="manage_products.php" class="manage">
                Manage Products
            </a>

            <a href="orders.php" class="orders">
                View Orders
            </a>

            <a href="sales_report.php" class="reports">
                Sales Report
            </a>

        </div>

    </div>


    <!-- Footer -->

    <div class="footer">

        &copy; <?php echo date("Y"); ?> MyShop | Seller Panel

    </div>

</body>

</html>
