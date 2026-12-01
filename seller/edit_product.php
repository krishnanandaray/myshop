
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

if (!isset($_GET["id"]) || !ctype_digit((string) $_GET["id"])) {
    header("Location: manage_products.php");
    exit;
}

$product_id = (int) $_GET["id"];

/* Get Product */
$stmt = $pdo->prepare("
    SELECT * FROM products
    WHERE id = ? AND seller_id = ?
");
$stmt->execute([$product_id, $seller_id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $product_name = trim($_POST["product_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $stock = $_POST["stock"] ?? "";

    $image_name = $product["image"];
    $new_image_path = "";

    /* Validate Product Details */
    if (
        $product_name === "" ||
        $price === "" ||
        !is_numeric($price) ||
        (float) $price <= 0 ||
        $stock === "" ||
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        (int) $stock < 0
    ) {
        $message = "Please enter valid product details.";
        $message_type = "error";

    } else {

        /* Upload New Image */
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $message = "Image upload failed.";
                $message_type = "error";

            } else {
                $tmp_path = $_FILES["image"]["tmp_name"];
                $image_info = getimagesize($tmp_path);

                $allowed_types = [
                    "image/jpeg" => "jpg",
                    "image/png"  => "png",
                    "image/webp" => "webp"
                ];

                $mime_type = $image_info["mime"] ?? "";

                if (
                    $image_info === false ||
                    !isset($allowed_types[$mime_type])
                ) {
                    $message = "Only JPG, PNG and WEBP images are allowed.";
                    $message_type = "error";

                } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                    $message = "Image size must be 5 MB or less.";
                    $message_type = "error";

                } else {
                    $upload_dir = "../uploads/products/";

                    if (
                        !is_dir($upload_dir) &&
                        !mkdir($upload_dir, 0755, true) &&
                        !is_dir($upload_dir)
                    ) {
                        $message = "Unable to create upload folder.";
                        $message_type = "error";
                    } else {
                        $image_name = uniqid("product_", true)
                                    . "." . $allowed_types[$mime_type];

                        $new_image_path = $upload_dir . $image_name;

                        if (!move_uploaded_file($tmp_path, $new_image_path)) {
                            $message = "Unable to save the new image.";
                            $message_type = "error";
                            $image_name = $product["image"];
                            $new_image_path = "";
                        }
                    }
                }
            }
        }

        /* Update Product */
        if ($message === "") {
            try {
                $sql = "UPDATE products
                        SET product_name = ?,
                            description = ?,
                            price = ?,
                            image = ?,
                            stock = ?
                        WHERE id = ? AND seller_id = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $product_name,
                    $description,
                    $price,
                    $image_name,
                    $stock,
                    $product_id,
                    $seller_id
                ]);

                /* Remove Old Image After Successful Update */
                if (
                    $new_image_path !== "" &&
                    !empty($product["image"])
                ) {
                    $old_image_path = "../uploads/products/"
                                    . basename($product["image"]);

                    if (
                        is_file($old_image_path) &&
                        realpath($old_image_path) !== realpath($new_image_path)
                    ) {
                        unlink($old_image_path);
                    }
                }

                $message = "Product updated successfully.";
                $message_type = "success";

                /* Refresh Product Data */
                $stmt = $pdo->prepare("
                    SELECT * FROM products
                    WHERE id = ? AND seller_id = ?
                ");
                $stmt->execute([$product_id, $seller_id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {

                if (
                    $new_image_path !== "" &&
                    is_file($new_image_path)
                ) {
                    unlink($new_image_path);
                }

                $message = "Unable to update product. Please try again.";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Product - MyShop</title>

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
    height: 50px;
    display: flex;
    align-items: center;
    padding: 0 22px;
    background: white;
    box-shadow: 0 2px 8px #0001;
}

.brand {
    color: #2563eb;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}

/* Form Container */
.container {
    width: 92%;
    max-width: 650px;
    margin: 14px auto;
    padding: 18px 24px;
    background: white;
    border-top: 4px solid #8b5cf6;
    border-radius: 9px;
    box-shadow: 0 3px 14px #00000010;
}

h1 {
    margin: 0 0 4px;
    color: #6d28d9;
    font-size: 23px;
}

.subtitle {
    margin: 0 0 14px;
    color: #64748b;
    font-size: 13px;
}

/* Messages */
.message {
    padding: 9px 11px;
    margin-bottom: 12px;
    border-radius: 5px;
    font-size: 13px;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

/* Form */
.form-group {
    margin-bottom: 11px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #374151;
    font-size: 13px;
    font-weight: bold;
}

input,
textarea {
    width: 100%;
    padding: 9px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    background: #f8fafc;
    font-family: Arial, sans-serif;
    font-size: 13px;
}

textarea {
    height: 65px;
    resize: vertical;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #8b5cf6;
    box-shadow: 0 0 0 2px #8b5cf620;
}

input[type="file"] {
    padding: 7px;
    background: #f0fdfa;
}

.current-image {
    margin-top: 8px;
}

.current-image img {
    width: 75px;
    height: 65px;
    object-fit: contain;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    background: white;
}

small {
    display: block;
    margin-top: 4px;
    color: #64748b;
    font-size: 11px;
}

/* Buttons */
.update-btn,
.back-btn {
    display: block;
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    text-align: center;
    color: white;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    margin-top: 9px;
}

.update-btn {
    background: #7c3aed;
}

.update-btn:hover {
    background: #6d28d9;
}

.back-btn {
    background: #0284c7;
}

.back-btn:hover {
    background: #0369a1;
}

/* Mobile */
@media (max-width: 600px) {
    .header {
        padding: 0 14px;
    }

    .container {
        width: auto;
        margin: 12px;
        padding: 16px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>
</head>

<body>

<header class="header">
    <a href="dashboard.php" class="brand">myshop</a>
</header>

<main class="container">

    <h1>Edit Product</h1>
    <p class="subtitle">Update your product information below.</p>

    <?php if ($message !== ""): ?>
        <div class="message <?= htmlspecialchars($message_type) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="product_name">Product Name *</label>
            <input
                type="text"
                id="product_name"
                name="product_name"
                maxlength="150"
                value="<?= htmlspecialchars($product["product_name"]) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($product["description"] ?? "") ?></textarea>
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="price">Price (₹) *</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0.01"
                    step="0.01"
                    value="<?= htmlspecialchars((string) $product["price"]) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="stock">Stock Quantity *</label>
                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    step="1"
                    value="<?= (int) $product["stock"] ?>"
                    required
                >
            </div>

        </div>

        <div class="form-group">
            <label for="image">Change Product Image</label>

            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/webp"
            >

            <small>JPG, PNG or WEBP · Maximum 5 MB</small>

            <?php if (!empty($product["image"])): ?>
                <div class="current-image">
                    <small>Current product image</small>
                    <img
                        src="../uploads/products/<?= rawurlencode(basename($product["image"])) ?>"
                        alt="Current product image"
                    >
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="update-btn">
            Update Product
        </button>

        <a href="manage_products.php" class="back-btn">
            Back to Products
        </a>

    </form>

</main>

</body>
</html>
