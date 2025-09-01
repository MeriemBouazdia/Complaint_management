<?php
session_start();
include("../users/includes/connection.php");
if (isset($_SESSION['login'])) {
    
    header("Location: /complaint/users/home.php");
    exit();
}
?>

