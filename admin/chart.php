

<div style="width: 50%; margin: auto left;">
    <canvas id="myChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php 
    include('../users/includes/connection.php');   

    $query = "SELECT s.nom AS service_name, COUNT(c.id) AS client_count
              FROM service s
              LEFT JOIN clients c ON s.id = c.id
              GROUP BY s.nom"; 

    $result = mysqli_query($conn, $query); 

    $services = [];
    $clients = [];

    while($row = mysqli_fetch_assoc($result)) {
        $services[] = $row['service_name'];
        $clients[] = $row['client_count'];
    } 
?>

<script>
    const serviceLabels = <?php echo json_encode($services); ?>;
    const clientData = <?php echo json_encode($clients); ?>;

    const ctx = document.getElementById('myChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: serviceLabels,
            datasets: [{
                label: 'Number of Clients',
                data: clientData,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>