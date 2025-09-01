<?php 
include("../users/includes/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>
    
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <link rel="stylesheet" href="../css/header.css">
    <style>
        body{

            font-family:Arial ,sans-serif;
            text-align:center;
            justify-content:center;
            margin-top:100px;
            display: flex;
        }
        .dashboard-cards {
            display: flex;
            justify-content: space-around;
            padding: 20px;
        }
        .dashboard-card {
            background: #f1f1f1;
            padding: 20px;
            width: 30%;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .charts {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            flex-wrap: wrap;
        }
        .chart-container {
            width: 48%;
        }
        canvas {
            background: #fff;
            border-radius: 10px;
            padding: 5px;
        }
    </style>
</head>
<body>
<?php include('sidebaradmin.php'); ?>
<div class="main-content ">

<div class="dashboard-cards">
    <div class="dashboard-card">
        <h2>Customer Number</h2>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(id) AS total FROM users");
        echo mysqli_fetch_assoc($result)['total'];
        ?>
    </div>
    <div class="dashboard-card">
        <h2>Complaint Number</h2>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(id) AS total FROM reclamation");
        echo mysqli_fetch_assoc($result)['total'];
        ?>
    </div>
    <div class="dashboard-card">
        <h2>Service Number</h2>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(id) AS total FROM services");
        echo mysqli_fetch_assoc($result)['total'];
        ?>
    </div>
</div>

<div class="charts">
    <div class="chart-container">
        <canvas id="clientChart"></canvas>
    </div>
    <div class="chart-container">
        <canvas id="complaintChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php 
$clientQuery = "SELECT s.name AS service_name, COUNT(us.user_id) AS total
FROM user_service us
JOIN services s ON us.service_id = s.id
GROUP BY s.name";

$clientResult = mysqli_query($conn, $clientQuery);
$clientLabels = $clientData = [];

while ($row = mysqli_fetch_assoc($clientResult)) {
$clientLabels[] = $row['service_name'];
$clientData[] = $row['total'];
}

$complaintQuery = "SELECT s.name AS services, COUNT(r.id) AS total 
                   FROM services s 
                   LEFT JOIN reclamation r ON s.id = r.id_services 
                   GROUP BY s.name";
$complaintResult = mysqli_query($conn, $complaintQuery);
$complaintLabels = $complaintData = [];
while ($row = mysqli_fetch_assoc($complaintResult)) {
    $complaintLabels[] = $row['services'];
    $complaintData[] = $row['total'];
}
?>

<script>
const clientCtx = document.getElementById('clientChart').getContext('2d');
new Chart(clientCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($clientLabels); ?>,
        datasets: [{
            label: 'Clients per Service',
            data: <?php echo json_encode($clientData); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Clients per Service'
            }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const complaintCtx = document.getElementById('complaintChart').getContext('2d');
new Chart(complaintCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($complaintLabels); ?>,
        datasets: [{
            label: 'Complaints per Service',
            data: <?php echo json_encode($complaintData); ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.6)'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Complaints per Service'
            }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
</div>
<script src="../js/mode.js"></script>
<script src="../js/app.js"></script>
</body>
</html>
