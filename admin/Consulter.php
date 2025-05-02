<?php 
session_start();
include('../users/includes/connection.php');
if (isset($_GET['action']) && isset($_GET['id'])) {
    $complaint_id = $_GET['id'];
    $action = $_GET['action'];

    
    if ($action == 'accept' || $action == 'refuse') {
    
        $status = ($action == 'accept') ? 'accepted' : 'refused';
        
        $update_query = "UPDATE reclamation SET status = '$status' WHERE ID = $complaint_id";
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Complaint status updated to $status');</script>";
            echo "<script>window.location = 'manage_complaints.php';</script>";
        } else {
            echo "<script>alert('Error updating status');</script>";
        }
    }
}


$query = "SELECT * FROM reclamation WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">                                                    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>Admin - Manage Complaints</title>
</head>
<body>
    <div class="container">
        <h1>Manage Complaints</h1>
        <table>
            <thead>
                <tr>
                    <th>Complaint ID</th>
                    <th>Client Name</th>
                    <th>Complaint Text</th>
                    <th>Service</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { 
                    $client_query = "SELECT name FROM users WHERE id = ".$row['id_users'];
                    $client_result = mysqli_query($conn, $client_query);
                    $client = mysqli_fetch_assoc($client_result);
                ?>
                    <tr>
                        <td><?php echo $row['ID']; ?></td>
                        <td>
                            <?php 
                            if ($client && isset($client['name'])) {
                                echo htmlspecialchars($client['name']);
                            } else {
                                echo 'Nom inconnu';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo $row['id_services']; ?></td>
                        <td>
                            <a href="Consulter.php?action=accept&id=<?php echo $row['ID']; ?>">Accept</a>
                            <a href="Consulter.php?action=refuse&id=<?php echo $row['ID']; ?>">Refuse</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    .container {
        max-width: 900px;
        margin: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    thead {
        background-color: #f4f4f4;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    a {
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        margin-right: 5px;
    }

    a[href*="accept"] {
        background-color: green;
    }

    a[href*="refuse"] {
        background-color: red;
    }
    </style>

</body>
</html>
