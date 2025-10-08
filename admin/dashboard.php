<?php 
include('includes/auth.php'); // Ensure the user is logged in as admin
include('../database/db.php'); // Include database connection

// Get Total Number of Clients
$total_clients_result = $conn->query("SELECT COUNT(*) AS total_clients FROM client_requests");
$total_clients = $total_clients_result->fetch_assoc()['total_clients'];

// Get Total Number of Maids
$total_maids_result = $conn->query("SELECT COUNT(*) AS total_maids FROM maid_applications");
$total_maids = $total_maids_result->fetch_assoc()['total_maids'];

// Get Clients and Maids by City
$clients_by_city = $conn->query("SELECT city, COUNT(*) AS count FROM client_requests GROUP BY city");
$maids_by_city = $conn->query("SELECT city, COUNT(*) AS count FROM maid_applications GROUP BY city");

// Get Recent Client Requests
$recent_clients = $conn->query("SELECT * FROM client_requests /*ORDER BY created_at DESC LIMIT 5*/");

// Get Recent Maid Applications
$recent_maids = $conn->query("SELECT * FROM maid_applications /*ORDER BY created_at DESC LIMIT 5*/");

// Get Pending Requests
$pending_clients_result = $conn->query("SELECT COUNT(*) AS pending_clients FROM client_requests /*WHERE status = 'pending'*/");
$pending_maids_result = $conn->query("SELECT COUNT(*) AS pending_maids FROM maid_applications /*WHERE status = 'pending'*/");
$pending_clients_count = $pending_clients_result->fetch_assoc()['pending_clients'];
$pending_maids_count = $pending_maids_result->fetch_assoc()['pending_maids'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- For Charts -->
</head>
<body>
    <?php include('includes/header.php'); ?>

    <div class="container">
        <h1>Admin Dashboard</h1>

        <!-- Analytics Section -->
        <div class="analytics">
            <div class="card">
                <h3>Total Clients</h3>
                <p><?php echo $total_clients; ?></p>
            </div>
            <div class="card">
                <h3>Total Maids</h3>
                <p><?php echo $total_maids; ?></p>
            </div>
            <div class="card">
                <h3>Pending Client Requests</h3>
                <p><?php echo $pending_clients_count; ?></p>
            </div>
            <div class="card">
                <h3>Pending Maid Applications</h3>
                <p><?php echo $pending_maids_count; ?></p>
            </div>
        </div>

        <!-- Clients and Maids by City -->
        <div class="city-stats">
            <h3>Clients by City</h3>
            <ul>
                <?php while ($row = $clients_by_city->fetch_assoc()) { ?>
                    <li><?php echo $row['city']; ?>: <?php echo $row['count']; ?> Clients</li>
                <?php } ?>
            </ul>

            <h3>Maids by City</h3>
            <ul>
                <?php while ($row = $maids_by_city->fetch_assoc()) { ?>
                    <li><?php echo $row['city']; ?>: <?php echo $row['count']; ?> Maids</li>
                <?php } ?>
            </ul>
        </div>

        <!-- Recent Client Requests -->
        <div class="recent-requests">
            <h3>Recent Client Requests</h3>
            <ul>
                <?php while ($row = $recent_clients->fetch_assoc()) { ?>
                    <li><?php echo $row['name']; ?> - <?php echo $row['city']; ?> - <?php echo $row['maid_type']; ?></li>
                <?php } ?>
            </ul>
        </div>

        <!-- Recent Maid Applications -->
        <div class="recent-maid-applications">
            <h3>Recent Maid Applications</h3>
            <ul>
                <?php while ($row = $recent_maids->fetch_assoc()) { ?>
                    <li><?php echo $row['name']; ?> - <?php echo $row['city']; ?> - <?php echo $row['job_type']; ?></li>
                <?php } ?>
            </ul>
        </div>

        <!-- Optional: Display Graph for City-wise Stats -->
        <h3>Clients and Maids by City (Graph)</h3>
        <canvas id="cityStatsChart"></canvas>

        <script>
            var ctx = document.getElementById('cityStatsChart').getContext('2d');
            var cityStatsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Clients', 'Maids'],
                    datasets: [
                        {
                            label: 'Ahmedabad',
                            data: [<?php echo $clients_by_city->num_rows; ?>, <?php echo $maids_by_city->num_rows; ?>],
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }
                    ]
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
    </div>
</body>
</html>
