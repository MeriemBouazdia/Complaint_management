<?php
include("../users/includes/connection.php");
$username = $_POST['username'] ?? 'Invité';

$sql = "SELECT name FROM admin WHERE name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$displayName = "Utilisateur Inconnu";
if ($row = $result->fetch_assoc()) {
    $displayName = htmlspecialchars($row['username']);
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <style>
        .sub-menu-warp {
            position: absolute;
            right: 10px;
            top: 10px;
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 250px;
        }
        .user-info {
            text-align: center;
        }
        .user-info img {
            width: 48px;
            height: 48px;
        }
        .user-info h2 {
            font-size: 18px;
            margin: 10px 0 0;
        }
    </style>
</head>
<body>
    <div class="sub-menu-warp">
        <div class="sub-menu">
            <div class="user-info">
                <img src="images/account_circle_58dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" alt="User Icon">
                <h2><?php echo $displayName; ?></h2>
            </div>
        </div>
    </div>
</body>
</html>
