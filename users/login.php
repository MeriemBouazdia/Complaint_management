<?php
include("includes/connection.php");
session_start();
error_reporting(0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
       
        if (password_verify($password, $row["password"])) {
            $_SESSION["email"] = $email;
            $_SESSION["id_user"] = $row["id"];
            if ($row["typeuser"] == "user") {
                header("Location: ../clients/homeclient.php");
                exit();
            } elseif ($row["typeuser"] == "admin") {
                header("Location: ../admin/homeadmin.php");
                exit();
            }
            } else {
                $error = "User type is not recognized.";
            }
        } else {
            $error = "Email or password incorrect.";
        }
    } else {
        $error = "Email or password incorrect.";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <form class="login-form" method="POST" action="login.php">
        <div class="container">
            <h2>Sign in</h2>

            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="input-box">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" name="submit" class="btn">Sign in</button>

            <div class="register-link">
                <p>Don't have an account? <a href="Register.php">Sign up here</a></p>
            </div>
        </div>
    </form>

    <div class="login-image">
        <img src="../image/undraw_sign-up_z2Ku.svg" alt="Secure Login Illustration">
    </div>
</body>
</html>
