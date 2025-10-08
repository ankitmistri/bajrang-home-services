<?php include('includes/auth.php'); include('../database/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Client Requests</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js"></script>
</head>
<body>
  <?php include('includes/header.php'); ?>
  <div class="container">
    <h2>Client Requests</h2>
    <input type="text" id="clientSearch" onkeyup="filterTable('clientSearch', 'clientTable')" placeholder="Search clients...">
    <button onclick="exportTableToCSV('clientTable', 'client_requests.csv')">Export to CSV</button>
    <table id="clientTable">
      <tr>
        <th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>City</th><th>Area</th><th>Maid Type</th><th>Instructions</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM client_requests");
      while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['phone']}</td>
        <td>{$row['email']}</td><td>{$row['city']}</td><td>{$row['area']}</td>
        <td>{$row['maid_type']}</td><td>{$row['instructions']}</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
