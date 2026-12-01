<?php

session_start();

require_once "database/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        $sql = "SELECT * FROM users WHERE email = ? AND status = 'active'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];

            // Redirect according to role

            if ($user["role"] == "admin") {

                header("Location: admin/dashboard.php");
                exit;

            } elseif ($user["role"] == "seller") {

                header("Location: seller/dashboard.php");
                exit;

            } elseif ($user["role"] == "customer") {

                header("Location: customer/dashboard.php");
                exit;
            }

        } else {

            $message = "Invalid email or password.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - MyShop</title>
    <link rel="stylesheet" href="css//style.css">
</head>
<body>

    <h1>Login</h1>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Email:</label><br>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <br>

    <a href="register.php">Create New Account</a>

    <br><br>

    <a href="index.php">Back to Home</a>

</body>
</html>