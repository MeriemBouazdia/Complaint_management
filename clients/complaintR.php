<?php
session_start();
include('../users/includes/connection.php');
$res = "SELECT * FROM complaintremark"; 
$result = mysqli_query($conn, $res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <link rel="stylesheet" href="../css/result.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <title>Complaint List</title>
</head>
<body>
  
<?php include('sidebarclient.php'); ?>

    <div class="container">
        <h2>Complaint Result</h2>
        <?php
        if ($result) {
            echo "<table border='1'>";
            echo "<tr><th>complaintNumber</th><th>status</th><th>remark</th><th>remarkDate</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['complaintNumber']}</td>";
                echo "<td>{$row['status']}</td>";
                echo"<td>{$row['remark']}</td>";
                echo"<td>{$row['remarkDate']}</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
        ?>
        <script src="../js/mode.js"></script>
        <script src="../js/app.js"></script>
    </div>
</body>
</html>