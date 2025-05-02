<?php
session_start();
include("../users/includes/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updatebtn'])) {
    $id = intval($_POST['id']);
    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
       
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $email, $hashedPassword, $id);
    } else {
        
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $email, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Profile updated successfully";
    } else {
        $_SESSION['status'] = "Profile not updated";
    }
    header('Location: homeclient.php');
    exit;
}

if (!isset($_GET['id'])) {
    echo "No user ID specified.";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "User not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <link rel="stylesheet" href="../css/update.css">
</head>
<body>
<?php include('sidebarclient.php');
    ?>
    <script src="../js/mode.js"></script>
    <script src="../js/app.js"></script>
<form class="form" method="POST" action="updateprofile.php">
    <h2>Update User</h2>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

    <label for="name">Name</label>
    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

    <label for="password">New Password </label>
    <input type="password" name="password" id="password">

    <input type="submit" name="updatebtn" value="Update" class="btn-create">
</form>

<script src="../js/mode.js"></script>
<script src="../js/app.js"></script>
</body>
</html>
