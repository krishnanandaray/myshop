
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "customer") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$search = trim($_GET["search"] ?? "");

if ($search != "") {
    $stmt = $pdo->prepare("
        SELECT products.*, users.name AS seller_name
        FROM products
        INNER JOIN users ON products.seller_id = users.id
        WHERE products.status = 'approved'
        AND (products.product_name LIKE ? OR products.description LIKE ?)
        ORDER BY products.id DESC
    ");

    $keyword = "%" . $search . "%";
    $stmt->execute([$keyword, $keyword]);

} else {
    $stmt = $pdo->query("
        SELECT products.*, users.name AS seller_name
        FROM products
        INNER JOIN users ON products.seller_id = users.id
        WHERE products.status = 'approved'
        ORDER BY products.id DESC
    ");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products - MyShop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f2ff;
    color: #333;
}

/* Header */
header {
    background: #6545d5;
    padding: 15px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.logo {
    color: white;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 12px;
    font-size: 14px;
}

/* Main */
.container {
    max-width: 1050px;
    margin: 25px auto;
    padding: 15px;
}

h1 {
    color: #6545d5;
    font-size: 25px;
    margin-bottom: 8px;
}

.description {
    color: #777;
    font-size: 14px;
    margin-bottom: 18px;
}

/* Search */
.search-form {
    display: flex;
    gap: 8px;
    margin-bottom: 22px;
}

.search-form input {
    flex: 1;
    min-width: 0;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

.search-form button {
    background: #6545d5;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 5px;
    cursor: pointer;
}

/* Products */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.product-card {
    background: white;
    padding: 12px;
    border-radius: 7px;
    border: 1px solid #e5e1fa;
}

.product-image,
.no-image {
    width: 100%;
    height: 140px;
    object-fit: contain;
    background: #f5f3ff;
    border-radius: 5px;
    margin-bottom: 10px;
}

.no-image {
    display: flex;
    justify-content: center;
    align-items: center;
    color: #6545d5;
    font-size: 13px;
}

.product-card h3 {
    font-size: 15px;
    margin-bottom: 8px;
}

.product-price {
    color: #079568;
    font-size: 17px;
    font-weight: bold;
    margin-bottom: 7px;
}

.seller-name {
    color: #777;
    font-size: 12px;
    margin-bottom: 12px;
}

.view-button {
    display: block;
    text-align: center;
    background: #6545d5;
    color: white;
    text-decoration: none;
    padding: 9px;
    border-radius: 5px;
    font-size: 13px;
}

.empty-message {
    background: white;
    padding: 25px;
    text-align: center;
    border-radius: 7px;
    grid-column: 1 / -1;
}

.clear-search {
    display: inline-block;
    margin-top: 12px;
    color: #6545d5;
}

/* Mobile */
@media(max-width: 750px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 450px) {
    header {
        padding: 14px;
    }

    nav a {
        margin-left: 5px;
        font-size: 12px;
    }

    .product-image,
    .no-image {
        height: 120px;
    }
}
</style>

</head>

<body>

<header>

    <a href="dashboard.php" class="logo">myshop</a>

    <nav>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <a href="../logout.php">Logout</a>
    </nav>

</header>

<div class="container">

    <h1> Explore Products</h1>

    <p class="description">
        Find your favourite products at MyShop.
    </p>

    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <div class="product-grid">

        <?php if (count($products) == 0): ?>

            <div class="empty-message">

                <h3>No Products Found</h3>

                <p>Try searching with another product name.</p>

                <?php if ($search != ""): ?>
                    <a href="products.php" class="clear-search">
                        View All Products
                    </a>
                <?php endif; ?>

            </div>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <?php if (!empty($product["image"])): ?>

                        <img
                            class="product-image"
                            src="../uploads/products/<?php echo htmlspecialchars($product["image"], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($product["product_name"], ENT_QUOTES, 'UTF-8'); ?>"
                        >

                    <?php else: ?>

                        <div class="no-image">
                            No Image
                        </div>

                    <?php endif; ?>

                    <h3>
                        <?php echo htmlspecialchars($product["product_name"]); ?>
                    </h3>

                    <p class="product-price">
                        ₹<?php echo number_format((float)$product["price"], 2); ?>
                    </p>

                    <p class="seller-name">
                        Seller: <?php echo htmlspecialchars($product["seller_name"]); ?>
                    </p>

                    <a
                        href="product_details.php?id=<?php echo (int)$product["id"]; ?>"
                        class="view-button"
                    >
                        View Product
                    </a>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
