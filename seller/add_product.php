
<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "") != "seller") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$message = "";
$message_type = "success";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $seller_id = $_SESSION["user_id"];
    $product_name = trim($_POST["product_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $stock = $_POST["stock"] ?? "";

    $image_name = "";
    $upload_path = "";

    // Validate product details
    if (
        $product_name === "" ||
        $price === "" ||
        !is_numeric($price) ||
        (float)$price <= 0 ||
        $stock === "" ||
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        (int)$stock < 0
    ) {
        $message = "Please enter valid product details.";
        $message_type = "error";

    } else {

        // Image upload
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] != UPLOAD_ERR_NO_FILE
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

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $image_name = uniqid("product_", true) .
                        "." . $allowed_types[$mime_type];

                    $upload_path = $upload_dir . $image_name;

                    if (!move_uploaded_file($tmp_path, $upload_path)) {

                        $message = "Could not save image.";
                        $message_type = "error";
                        $image_name = "";
                    }
                }
            }
        }

        // Insert product without admin approval
        if ($message === "") {

            try {

                $sql = "INSERT INTO products
                    (seller_id, product_name, description, price, image, stock, status)
                    VALUES (?, ?, ?, ?, ?, ?, 'approved')";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $seller_id,
                    $product_name,
                    $description,
                    $price,
                    $image_name,
                    $stock
                ]);

                $message = "Product added successfully!";
                $message_type = "success";

            } catch (PDOException $e) {

                if (
                    $image_name !== "" &&
                    $upload_path !== "" &&
                    file_exists($upload_path)
                ) {
                    unlink($upload_path);
                }

                $message = "Unable to add product. Please try again.";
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

<title>Add Product - MyShop</title>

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
    height: 52px;
    display: flex;
    align-items: center;
    padding: 0 24px;
    background: white;
    box-shadow: 0 2px 8px #0001;
}

.brand {
    color: #2563eb;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}

/* Main Form */

.container {
    width: 92%;
    max-width: 650px;
    margin: 12px auto;
    padding: 16px 24px;
    background: white;
    border-top: 4px solid #8b5cf6;
    border-radius: 9px;
    box-shadow: 0 3px 14px #00000010;
}

h1 {
    color: #6d28d9;
    font-size: 22px;
    margin: 0 0 4px;
}

.subtitle {
    margin: 0 0 12px;
    color: #64748b;
    font-size: 13px;
}

/* Messages */

.message {
    padding: 8px 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    font-size: 13px;
    line-height: 1.4;
}

.success {
    background: #dcfce7;
    color: #166534;
    border-left: 4px solid #22c55e;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* Input Fields */

.form-group {
    margin-bottom: 10px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

label {
    display: block;
    margin-bottom: 4px;
    font-size: 13px;
    font-weight: bold;
}

input,
textarea {
    width: 100%;
    padding: 9px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    font-family: Arial, sans-serif;
    font-size: 13px;
    background: #f8fafc;
}

textarea {
    height: 58px;
    resize: vertical;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #8b5cf6;
}

input[type="file"] {
    padding: 6px;
    background: #f0fdfa;
}

small {
    display: block;
    margin-top: 3px;
    color: #0f766e;
    font-size: 11px;
}

/* Buttons */

.add-btn,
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
    margin-top: 8px;
}

.add-btn {
    background: #7c3aed;
}

.add-btn:hover {
    background: #6d28d9;
}

.back-btn {
    background: #0284c7;
}

.back-btn:hover {
    background: #0369a1;
}

/* Responsive */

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

    <h1>Add New Product</h1>

    <p class="subtitle">
        Enter your product details below.
    </p>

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
                placeholder="Enter product name"
                required
            >

        </div>

        <div class="form-group">

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                placeholder="Describe your product"
            ></textarea>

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
                    placeholder="Enter price"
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
                    placeholder="Enter quantity"
                    required
                >

            </div>

        </div>

        <div class="form-group">

            <label for="image">Product Image</label>

            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/webp"
            >

            <small>
                JPG, PNG or WEBP · Maximum 5 MB
            </small>

        </div>

        <button type="submit" class="add-btn">
            + Add Product
        </button>

        <a href="dashboard.php" class="back-btn">
            Back to Dashboard
        </a>

    </form>

</main>

</body>
</html>
