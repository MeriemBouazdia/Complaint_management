<?php 
session_start();
include("../users/includes/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/homeS.css">
    <script src="../js/app.js" defer></script>    
</head>
<body>

<?php include('includes/sidebar.html'); ?>

<div class="services">
    <?php 
    $query = "SELECT name, description FROM services";
    $result = mysqli_query($conn, $query);
    if($result && mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<div class='service-item'>";
            echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No services found.</p>";
    }
    ?>
</div>
<script src="../js/mode.js"></script>
</body>
</html>
