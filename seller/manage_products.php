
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

$seller_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("
    SELECT * FROM products
    WHERE seller_id = ?
    ORDER BY id DESC
");

$stmt->execute([$seller_id]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products - MyShop</title>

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

        .header {
            background: #ffffff;
            padding: 18px 30px;
            box-shadow: 0 2px 10px #00000012;
        }

        .brand {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 8px;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .product-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px #0000000d;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px #00000012;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #f8fafc;
            padding: 12px;
            display: block;
        }

        .no-image {
            height: 200px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            margin: 0 0 15px;
            font-size: 20px;
            overflow-wrap: anywhere;
        }

        .product-info p {
            margin: 10px 0;
            color: #475569;
            font-size: 15px;
        }

        .price {
            color: #059669 !important;
            font-size: 20px !important;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.approved {
            background: #dcfce7;
            color: #166534;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status.rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
        }

        .edit-btn:hover {
            background: #1d4ed8;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .empty {
            background: white;
            padding: 35px;
            border-radius: 10px;
            text-align: center;
            color: #64748b;
        }

        .back-btn {
            display: inline-block;
            margin-top: 28px;
            padding: 12px 20px;
            background: #0f172a;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #334155;
        }

        @media (max-width: 850px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .header {
                padding: 16px 20px;
            }

            .container {
                margin-top: 25px;
                padding: 0 14px;
            }

            .product-grid {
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

    <h1>Manage Products</h1>
    <p class="subtitle">View, edit and manage your products.</p>

    <?php if (count($products) == 0): ?>

        <div class="empty">
            <h3>No Products Found</h3>
            <p>You have not added any products yet.</p>
        </div>

    <?php else: ?>

        <div class="product-grid">

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <?php if (!empty($product["image"])): ?>

                        <img
                            class="product-image"
                            src="../uploads/products/<?php echo rawurlencode(basename($product["image"])); ?>"
                            alt="<?php echo htmlspecialchars($product["product_name"]); ?>"
                        >

                    <?php else: ?>

                        <div class="no-image">No Image Available</div>

                    <?php endif; ?>

                    <div class="product-info">

                        <h3>
                            <?php echo htmlspecialchars($product["product_name"]); ?>
                        </h3>

                        <p class="price">
                            ₹<?php echo number_format((float)$product["price"], 2); ?>
                        </p>

                        <p>
                            <strong>Stock:</strong>
                            <?php echo (int)$product["stock"]; ?>
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <span class="status <?php echo htmlspecialchars(strtolower($product["status"])); ?>">
                                <?php echo htmlspecialchars($product["status"]); ?>
                            </span>
                        </p>

                        <div class="actions">

                            <a
                                class="btn edit-btn"
                                href="edit_product.php?id=<?php echo (int)$product["id"]; ?>"
                            >
                                Edit
                            </a>

                            <a
                                class="btn delete-btn"
                                href="delete_product.php?id=<?php echo (int)$product["id"]; ?>"
                                onclick="return confirm('Are you sure you want to delete this product?');"
                            >
                                Delete
                            </a>

                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">
        &larr; Back to Dashboard
    </a>

</main>

</body>
</html>
