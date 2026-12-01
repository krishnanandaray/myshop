<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>MyShop - Online Shopping</title>
    <link rel="stylesheet" href="css//style.css">
</head>
<body>

    <h1>Welcome to MyShop</h1>
    <p>Online Shopping Marketplace</p>

    <?php if (isset($_SESSION['user_id'])): ?>

        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <br><br>
        <a href="register.php">Create Account</a>

    <?php endif; ?>

</body>
</html>