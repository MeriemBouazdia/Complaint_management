<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/connection.php'); 

if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $prenom  = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $typeuser = $_POST['typeuser'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $query1 = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($query1) > 0) {
            echo "<script>alert('Email already in use');</script>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users(name, prenom, email, password, typeuser) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $name, $prenom, $email, $hashedPassword, $typeuser);
            $result = mysqli_stmt_execute($stmt);

            if ($result) {
                header("Location: login.php");
                exit();
            } else {
                echo "<script>alert('Registration failed. Please try again.');</script>";
                var_dump(mysqli_error($conn));
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../css/Register.css">
    <title>Sign Up</title>
</head>
<body>
    <form class="login-form" method="POST" action="Register.php">
        <div class="container">
            <h2>Sign Up</h2>
            <div class="input-box">
                <label for="name">Name</label>
                <input name="name" type="text" id="name" placeholder="Enter your name" required>
                <label for="name">Lastname</label>
                <input name="prenom" type="text" id="name" placeholder="Enter your Lastname" required>

                <label for="email">Email</label>
                <input name="email" type="email" id="email" placeholder="Enter your email" required>

                <label for="password">Password</label>
                <input name="password" type="password" placeholder="Enter your password" required>

                <label for="confirm_password">Confirm Password</label>
                <input name="confirm_password" type="password" placeholder="Confirm your password" required>
           
            <label for="typeuser">Type User:</label>
            <select name="typeuser" id="typeuser" required>
    <option value="" disabled selected>-- Select a user type --</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>
</div>

            <button type="submit" name="submit" class="btn">Sign Up</button>

            <div class="register-link">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </form>
</body>
</html>
