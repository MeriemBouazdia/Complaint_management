<?php
session_start();
error_reporting(0);
include('../users/includes/connection.php');

$serviceR = mysqli_query($conn, "SELECT id, nom FROM service");

$id_client = $_SESSION['client_id']; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $complaint_level = mysqli_real_escape_string($conn, $_POST['complaint_level']);
    $description = mysqli_real_escape_string($conn, $_POST['text']);

    $sql = "INSERT INTO reclamation (id_client, id_service, description, niveau, type, status)
            VALUES ('$id_client', '$service', '$description', '$complaint_level', 'standard', 'pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Complaint submitted successfully');</script>";
    } else {
        echo "<script>alert('Error submitting complaint');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Form</title>
    <link rel="stylesheet" href="../css/complaint.css">
    <link rel="stylesheet" href="../css/sidbar.css">
    <link rel="stylesheet" href="../css/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include("sidbar.php"); ?>
    
    <div class="content">
        
        <div class="form-container">
            <form method="POST" action="">
            <h1 class="form-title">Complaint</h1>
                <div class="input1">
                    <label for="service">Services</label>
                    <select name="service" id="service" required>
                        <option value="">-- Select Service --</option>
                        <?php while ($row = mysqli_fetch_assoc($serviceR)): ?>
                            <option value="<?= htmlspecialchars($row['id']) ?>">
                                <?= htmlspecialchars($row['nom']) ?>
                            </option>
                        <?php endwhile; ?>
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
                    <textarea name="text" id="text" placeholder="Describe your complaint..." rows="6" required></textarea>
                </div>

                <button type="submit" name="submit">Submit</button>
            </form>
        </div>
    </div>

    <script src="complaint.js"></script>
</body>
</html>
