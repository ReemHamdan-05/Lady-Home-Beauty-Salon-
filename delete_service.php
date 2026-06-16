<?php
session_start();
include('connect.php');

if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $delete_id = mysqli_real_escape_string($conn, $_GET['id']);
    mysqli_query($conn, "DELETE FROM services WHERE id = '$delete_id'");
}

header("Location: services.php");
exit();
?>