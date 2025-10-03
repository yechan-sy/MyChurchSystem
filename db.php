<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "graceandtruth_db"; // ito yung database name mo

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
