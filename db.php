<?php
$host = "localhost";
$user = "np03cy4s250024";
$pass = "XQ5fwmV0Qw";
$dbname = "np03cy4s250024";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
