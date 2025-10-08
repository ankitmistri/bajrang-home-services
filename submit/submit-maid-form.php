<?php
include('../database/db.php');
$name = $_POST['name'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$area = $_POST['area'];
$age = $_POST['age'];
$job_type = $_POST['job_type'];
$experience = $_POST['experience'];
$notes = $_POST['notes'];

$sql = "INSERT INTO maid_applications (name, phone, city, area, age, job_type, experience, notes)
        VALUES ('$name', '$phone', '$city', '$area', '$age', '$job_type', '$experience', '$notes')";

if ($conn->query($sql) === TRUE) {
    echo "Application submitted successfully. <a href='../index.php'>Go back</a>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>