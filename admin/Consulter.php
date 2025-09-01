<?php
include("../users/includes/connection.php");


$query = mysqli_query($conn, "SELECT * FROM reclamation WHERE Etate = 'en_cour_traitement'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <title>Document</title>
</head>
<body>
    <?php include("sidebaradmin.php"); ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Priority</th>
            <th>Actions</th>
            
        </tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo $row['priority']; ?></td>
            <td>
                <a href="process_complaint.php?action=accept&id=<?php echo $row['id']; ?>">Accept</a>
                <a href="process_complaint.php?action=refuse&id=<?php echo $row['id']; ?>">Refuse</a>
            </td>
           
        </tr>
    <?php } ?>

    </tbody>
</table>
<style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            margin-top: 50px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        table {
            width: 50%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin-left:30%;
        }

        thead {
            background-color:rgb(34, 7, 129);
            color: white;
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

        h1 {
            text-align: center;
            color: #333;
        }
    </style> 
    
<script src="../js/mode.js"></script>
<script src="../js/app.js"></script>
</body>
</html>
