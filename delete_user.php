<?php
session_start();
include('connect.php');

if(!isset($_SESSION['id']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $delete_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    if($delete_id != $_SESSION['id']){
        mysqli_query($conn, "DELETE FROM user WHERE id = '$delete_id'");
    }
}

header("Location: employee.php");
exit();
?>