<?php
session_start();
include("../users/includes/connection.php");

if (!isset($_SESSION["email"])) {
   
    header("Location: ../users/login.php");
    exit();
}

$email = $_SESSION["email"]; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   
    <link rel="stylesheet" href="../css/add-customer.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
   
    <link rel="stylesheet" href="../css/header.css">

    <title>Home | Admin</title>
</head>
<body>

<?php include('sidebaradmin.php'); ?>
<?php include('Dashbord.php'); ?>


    <script src="../js/mode.js"></script>
    <script src="../js/app.js"></script>
</body>
</html>
