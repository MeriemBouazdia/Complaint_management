<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../users/includes/connection.php');
$serviceR = mysqli_query($conn, "SELECT id, name FROM services");
$id_user = $_SESSION['id_user']; 
if (!isset($_SESSION['id_user'])) {
    header('Location:../users/login.php');
    exit();
}

if (isset($_POST['submit'])) {
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $complaint_level = mysqli_real_escape_string($conn, $_POST['complaint_level']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO reclamation (id_users, id_services, description, niveau)
            VALUES ('$id_user', '$service', '$description', '$complaint_level')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Complaint submitted successfully');</script>";
} else {
    echo "<script>alert('Error submitting complaint: " . mysqli_error($conn) . "');</script>";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Form</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/complaint.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include("sidebarclient.php"); ?>
    
    <div class="content">
        
        <div class="form-container">
            <form method="POST" action="add_complaint.php">
            <h1 class="form-title">Complaint</h1>
                <div class="input1">
                    <label for="service">Services</label>
                    <select name="service" id="service" required>
                        <option value="">-- Select Service --</option>
                        <?php while ($row = mysqli_fetch_assoc($serviceR)): ?>
                            <option value="<?= htmlspecialchars($row['id']) ?>">
                                <?= htmlspecialchars($row['name']) ?>
                            </option>
                        <?php endwhile;?>
                    </select>
                </div>

                <div class="input2">
                    <label for="complaint_level">Complaint Level</label>
                    <select name="complaint_level" id="complaint_level" required>
                        <option value="">-- Select Level --</option>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>

                <div class="input3">
                    <label for="text">Your Complaint</label>
                    <textarea type="text" id="text" name="description" placeholder="Describe your complaint..." rows="6" required></textarea>
                </div>

                <button type="submit" name="submit">Submit</button>
            </form>
        </div>
    </div>
    <script src="../js/mode.js"></script>
    <script src="../js/app.js"></script>
    <script src="complaint.js"></script>
</body>
</html>
