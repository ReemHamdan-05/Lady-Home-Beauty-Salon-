<?php
session_start();
include('connect.php');

if(!isset($_SESSION['id']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name_user']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $specialty = mysqli_real_escape_string($conn, $_POST['specialty']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    $sql = "INSERT INTO user (name_user, phone_number, specialty, type) 
            VALUES ('$name', '$phone', '$specialty', '$type')";
    
    if(mysqli_query($conn, $sql)){
        header("Location: employee.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Employee - Lady Home Salon</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins, sans-serif;
}

:root{
    --beige:#E8DCCF;
    --dark:#0b0b0b;
}

body{
    background:var(--dark);
    color:white;
    display:flex;
    min-height:100vh;
}

.main{
    margin-left:250px;
    padding:40px;
    width:100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.box{
    background:#111;
    padding:40px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.15);
    width: 100%;
    max-width: 500px;
    margin-right: 200px;
}

.box h2{
    color:var(--beige);
    margin-bottom:25px;
}

.box label{
    display: block;
    color: var(--beige);
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.box input{
    width:100%;
    padding:14px;
    margin-bottom:20px;
    border:none;
    border-radius:12px;
    background:#1c1c1c;
    color:white;
}

.btn{
    background:var(--beige);
    color:black;
    padding:12px 24px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
}

.btn:hover{
    background: #dfd2c3;
}

.btn-danger{
    background:#2a1b1b;
    color:#ff6b6b;
    border:1px solid rgba(255,107,107,0.2);
}

.btn-danger:hover{
    background: red;
    color: white;
}

.button-group{
    display: flex;
    gap: 10px;
}

</style>
</head>

<body>

<div class="main">

<div class="box">

<h2>Add New Employee</h2>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name_user" placeholder="Enter full name" required>

    <label>Phone Number:</label>
    <input type="text" name="phone_number" placeholder="Enter phone number" required>

   <label>Specialty:</label>   
<select name="specialty" style="width:100%; padding:14px; margin-bottom:20px; border:none; border-radius:12px; background:#1c1c1c; color:white;" required>
    <option value="">Select Specialty (Service)</option>
    <?php 
    $sql_services = "SELECT s_name FROM services";
    $result_services = mysqli_query($conn, $sql_services);
    while($service = mysqli_fetch_assoc($result_services)) { 
    ?>
        <option value="<?php echo htmlspecialchars($service['s_name']); ?>">
            <?php echo htmlspecialchars($service['s_name']); ?>
        </option>
    <?php } ?>
</select>
    <label>Type:</label>
    <select name="type" style="width:100%; padding:14px; margin-bottom:20px; border:none; border-radius:12px; background:#1c1c1c; color:white;" required>
        <option value="admin">Admin</option>
        <option value="employee">Employee</option>
    </select>

    <div class="button-group">
        <button class="btn" type="submit" name="add">Add Employee</button>
        <a href="employee.php" class="btn btn-danger">Back</a>
    </div>

</form>

</div>

</div>

</body>
</html>