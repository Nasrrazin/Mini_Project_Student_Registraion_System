<?php
$host = "localhost";
$user = "root"; // change if needed
$pass = ""; // your MySQL password
$db = "studentregistration";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>