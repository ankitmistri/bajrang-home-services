<?php include('includes/auth.php'); include('../database/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Maid Applications</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js"></script>
</head>
<body>
  <?php include('includes/header.php'); ?>
  <div class="container">
    <h2>Maid Applications</h2>
    <input type="text" id="maidSearch" onkeyup="filterTable('maidSearch', 'maidTable')" placeholder="Search maids...">
    <button onclick="exportTableToCSV('maidTable', 'maid_applications.csv')">Export to CSV</button>
    <table id="maidTable">
      <tr>
        <th>ID</th><th>Name</th><th>Phone</th><th>City</th><th>Area</th><th>Age</th><th>Job Type</th><th>Experience</th><th>Notes</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM maid_applications");
      while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['phone']}</td>
        <td>{$row['city']}</td><td>{$row['area']}</td><td>{$row['age']}</td>
        <td>{$row['job_type']}</td><td>{$row['experience']}</td><td>{$row['notes']}</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
