<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] != "seller") {
    header("Location: ../login.php");
    exit;
}

require_once "../database/database.php";

$seller_id = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: manage_products.php");
    exit;
}

$product_id = $_GET["id"];

/* Get image name */

$stmt = $pdo->prepare("
    SELECT image FROM products
    WHERE id = ? AND seller_id = ?
");

$stmt->execute([$product_id, $seller_id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($product) {

    /* Delete database record */

    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE id = ? AND seller_id = ?
    ");

    $stmt->execute([$product_id, $seller_id]);

    /* Delete image */

    if (!empty($product["image"])) {

        $image_path = "../uploads/products/" . $product["image"];

        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
}

header("Location: manage_products.php");
exit;

?>