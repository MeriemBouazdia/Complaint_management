<?php
session_start();
include('../users/includes/connection.php');
$user_id = $_SESSION['id_user'];
if (!isset($_SESSION['id_user'])) {
    echo "You must be logged in to view your complaints.";
    exit;
}
$res = "
    SELECT cr.complaintNumber, cr.status, cr.remark, cr.remarkDate 
    FROM complaintremark cr
    INNER JOIN reclamation r ON cr.complaintNumber = r.ID
    WHERE r.id_users = $user_id
    ORDER BY cr.remarkDate DESC";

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
    <style>
        .status-in-progress {
            color: orange;
            font-weight: bold;
        }
        .status-pending {
            color: red;
            font-weight: bold;
        }
        .status-resolved {
            color: green;
            font-weight: bold;
        }
    </style>
    <title>Complaint List</title>
</head>
<body>
<?php include('sidebarclient.php'); ?>
    <div class="container">
        <h2>Complaint Result</h2>
        <?php
        if ($result) {
            echo "<table border='1'>";
            echo "<tr><th>complaintNumber</th><th>remark</th><th>remarkDate</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['complaintNumber']}</td>";
                echo "<td>{$row['remark']}</td>";
                echo "<td>{$row['remarkDate']}</td>";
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
