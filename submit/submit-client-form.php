<?php
include('../database/db.php');
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$city = $_POST['city'];
$area = $_POST['area'];
$maid_type = $_POST['maid_type'];
$instructions = $_POST['instructions'];

$sql = "INSERT INTO client_requests (name, phone, email, city, area, maid_type, instructions)
        VALUES ('$name', '$phone', '$email', '$city', '$area', '$maid_type', '$instructions')";

if ($conn->query($sql) === TRUE) {
    echo "Request submitted successfully. <a href='../index.php'>Go back</a>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>