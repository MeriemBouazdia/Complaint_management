<?php
session_start();
include('../users/includes/connection.php');

if (isset($_POST['submit'])) {
    $service_code = $_POST['service_code'];
    $service_name = $_POST['service_name'];
    $service_description = $_POST['service_description'];

    $stmt = $conn->prepare("INSERT INTO services (id, name, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $service_code, $service_name, $service_description);

    if ($stmt->execute()) {
        header("Location: serviceR.php");
        exit();
    } else {
        echo "<p style='color:red;'>MySQL Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/service.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <link rel="stylesheet" href="../css/header.css">
    <title>Add Service</title>
    
</head>
<body>
  

<?php include('sidebaradmin.php'); ?>
    <div class="container">
       
        <form method="POST" action="">
            <div class="form-group">
            <h2>Add Service</h2>
                <label for="service_code">Service Code:</label>
                <input type="text" name="service_code" required>
                
                <label for="service_name">Service Name:</label>
                <input type="text" name="service_name" required>

                <label for="service_description">Service Description:</label>
                <textarea name="service_description" rows="4" required></textarea>

                <button type="submit" name="submit">Add Service</button>
            </div>
        </form>
    </div>
    <script src="../js/mode.js"></script>
    <script src="../js/app.js"></script>
</body>
</html>