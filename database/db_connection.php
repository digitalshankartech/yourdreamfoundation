<?php
$servername = "localhost";
$username = "sdbbin_yourdream";
$password = "${cr^IM)tj[#";
$dbname = "sdbbin_dream24";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
