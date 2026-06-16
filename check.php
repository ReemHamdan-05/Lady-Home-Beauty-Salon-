<?php
session_start();
include('connect.php');

$name = $_POST['name'];
$password = $_POST['password'];

$sql = "SELECT * FROM user 
        WHERE name_user='$name' 
        AND pass_user='$password'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    $_SESSION['id'] = $row['id'];
    $_SESSION['name'] = $row['name_user'];
    $_SESSION['type'] = $row['type'];

    // redirect based on type
    if ($row['type'] == 'admin') {
        header("Location: admin.php");
        exit();
    } 
    else if ($row['type'] == 'employee') {
        header("Location: employee_profile.php");
        exit();
    } 
    else {
        header("Location: user.php");
        exit();
    }
}
else {

    echo "<script>
        alert('Username or password is wrong!');
        window.location.href='login.php';
    </script>";
}
