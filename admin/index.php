<?php
include('../database/db.php');

function displayTable($conn, $tableName, $title) {
  $result = $conn->query("SELECT * FROM $tableName");
  echo "<h2>$title</h2>";
  if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr>";
    while ($field = $result->fetch_field()) {
      echo "<th>{$field->name}</th>";
    }
    echo "</tr>";
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      foreach ($row as $cell) {
        echo "<td>$cell</td>";
      }
      echo "</tr>";
    }
    echo "</table><br><br>";
  } else {
    echo "<p>No records found in $tableName.</p>";
  }
}

echo "<h1>Admin Panel</h1>";
displayTable($conn, 'client_requests', 'Client Requests');
displayTable($conn, 'maid_applications', 'Maid Applications');
$conn->close();
?>
<style>
  body {
    font-family: Arial, sans-serif;
    padding: 40px;
    background: #f0f0f0;
  }
  h1 {
    text-align: center;
    color: #0b5394;
  }
  table {
    width: 100%%;
    background: #fff;
    border-collapse: collapse;
    margin-bottom: 40px;
  }
  th, td {
    border: 1px solid #ccc;
    padding: 12px;
    text-align: left;
  }
  th {
    background-color: #0b5394;
    color: white;
  }
</style>
