<?php

require_once "database/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if (empty($name) || empty($email) || empty($password) || empty($role)) {

        $message = "Please fill all fields.";

    } else {

        // Check email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {

            $message = "Email already registered.";

        } else {

            // Password encryption
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $sql = "INSERT INTO users (name, email, password, role)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$name, $email, $hashed_password, $role])) {

                $message = "Registration successful! You can now login.";

            } else {

                $message = "Registration failed.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - MyShop</title>
    <link rel="stylesheet" href="css//style.css">
</head>
<body>

    <h1>Create Account</h1>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Name:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Register As:</label><br>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
        </select>

        <br><br>

        <button type="submit">Register</button>

    </form>

    <br>

    <a href="login.php">Already have an account? Login</a>

    <br><br>

    <a href="index.php">Back to Home</a>

</body>
</html>