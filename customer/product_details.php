
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

if (!isset($_GET["id"])) {
    header("Location: products.php");
    exit;
}

$product_id = $_GET["id"];

$stmt = $pdo->prepare("
    SELECT products.*, users.name AS seller_name
    FROM products
    INNER JOIN users ON products.seller_id = users.id
    WHERE products.id = ?
    AND products.status = 'approved'
");

$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($product["product_name"]); ?> - MyShop</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        /* Blue Header */
        .customer-header {
            background: #2563eb;
            padding: 14px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-size: 15px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Product Details */
        .customer-container {
            max-width: 850px;
            margin: 35px auto;
            padding: 15px;
        }

        .product-details {
            background: white;
            padding: 22px;
            border-radius: 8px;
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .product-details img {
            width: 280px;
            height: 250px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .product-info {
            flex: 1;
        }

        .product-info h1 {
            font-size: 24px;
            margin-top: 5px;
        }

        .price {
            color: #2563eb;
            font-size: 22px;
            font-weight: bold;
        }

        .product-info p {
            font-size: 15px;
            line-height: 1.5;
        }

        input {
            width: 65px;
            padding: 8px;
            margin-right: 8px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .out-stock {
            color: red;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .customer-header {
                padding: 12px;
                flex-direction: column;
                gap: 12px;
            }

            nav a {
                margin: 0 6px;
                font-size: 13px;
            }

            .product-details {
                flex-direction: column;
            }

            .product-details img {
                width: 100%;
                height: 220px;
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

    <div class="product-details">

        <?php if (!empty($product["image"])): ?>
            <img
                src="../uploads/products/<?php echo htmlspecialchars($product["image"]); ?>"
                alt="Product"
            >
        <?php endif; ?>

        <div class="product-info">

            <h1>
                <?php echo htmlspecialchars($product["product_name"]); ?>
            </h1>

            <div class="price">
                ₹<?php echo number_format($product["price"], 2); ?>
            </div>

            <p>
                <?php echo nl2br(htmlspecialchars($product["description"])); ?>
            </p>

            <p>
                Available Stock: <?php echo (int)$product["stock"]; ?>
            </p>

            <p>
                Seller:
                <?php echo htmlspecialchars($product["seller_name"]); ?>
            </p>

            <?php if ($product["stock"] > 0): ?>

                <form method="POST" action="cart.php">

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?php echo (int)$product["id"]; ?>"
                    >

                    <input
                        type="number"
                        name="quantity"
                        value="1"
                        min="1"
                        max="<?php echo (int)$product["stock"]; ?>"
                        required
                    >

                    <button type="submit" name="add_to_cart">
                        Add to Cart
                    </button>

                </form>

            <?php else: ?>

                <p class="out-stock">Out of Stock</p>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
