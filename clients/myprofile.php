<?php 
session_start();
error_reporting(0);
include('../users/includes/connection.php');
$user_id = $_SESSION['id_user'];  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/myprofile.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <title>My Profile</title>
</head>
<body>
<?php include('sidebarclient.php');
    ?>
    <div class="container">
        <div class="profile">
         <?php
         $select = mysqli_query($conn, "SELECT * FROM `users` WHERE id='$user_id'")
             or die('Query failed');
    
         if (mysqli_num_rows($select) > 0) {
            $fetch = mysqli_fetch_assoc($select);      
         }
       
         if (!empty($fetch['image']) && file_exists('uploaded_img/' . $fetch['image'])) {
             echo '<img src="uploaded_img/' . htmlspecialchars($fetch['image']) . '" alt="User Image">';
         } else {
             echo '<img src="../image/download.png" alt="Default Avatar">';
         }
         ?>   
         <h3><?php echo htmlspecialchars($fetch['name']); ?></h3>
         <p><?php echo htmlspecialchars($fetch['email']); ?></p>
         <a href="updateprofile.php?id=<?php echo urlencode($user_id); ?>" class="btn">Update</a>


         <a href="homeclient.php?logout=<?php echo urlencode($user_id); ?>" class="delete-btn">Logout</a>
         <p>New? <a href="../users/login.php">Login</a> or <a href="../users/Register.php">Register</a></p>
        </div>
    </div>
    <script src="../js/mode.js"></script>
    <script src="../js/app.js"></script>
</body>
</html>
