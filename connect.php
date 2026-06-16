<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "salon";
$conn = mysqli_connect($host, $username, $password, $db_name,3307);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
  ?>
