<?php
$host = "localhost";
$user = "root";      // change if needed
$pass = "";          // change if needed
$db   = "userpage";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
