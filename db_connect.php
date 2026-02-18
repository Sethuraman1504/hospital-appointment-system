<?php
$servername = "localhost";
$username = "root";       // your MySQL username
$password = "";           // your MySQL password
$dbname = "hospital_db";  // your database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
