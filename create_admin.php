<?php

require_once "database/database.php";

$name = "Mintu";
$email = "mintu@myshop.com";
$password = "admin123";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, password, role, status)
        VALUES (?, ?, ?, 'admin', 'active')";

$stmt = $pdo->prepare($sql);

if ($stmt->execute([$name, $email, $hashed_password])) {
    echo "Admin created successfully!";
} else {
    echo "Failed to create admin.";
}

?>