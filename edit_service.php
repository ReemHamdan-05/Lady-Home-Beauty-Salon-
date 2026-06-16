<?php
session_start();
include('connect.php');

if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_POST['update_service'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $s_name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $s_description = mysqli_real_escape_string($conn, $_POST['s_description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $sql_update = "UPDATE services SET s_name='$s_name', s_description='$s_description', price='$price' WHERE id='$id'";
    mysqli_query($conn, $sql_update);

    header("Location: services.php");
    exit();
}

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM services WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $service = mysqli_fetch_assoc($result);
    
    if(!$service){
        header("Location: services.php");
        exit();
    }
} else {
    header("Location: services.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Service - Lady Home Salon</title>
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
.sidebar{
    width:250px;
    background:#0f0f0f;
    border-right:1px solid rgba(232,220,207,.2);
    padding:25px;
    position:fixed;
    height:100vh;
}
.sidebar h2{
    color:var(--beige);
    margin-bottom:30px;
}
.sidebar a{
    display:block;
    padding:12px;
    margin-bottom:10px;
    text-decoration:none;
    color:#ccc;
    border-radius:10px;
}
.sidebar a:hover, .sidebar a.active-link{
    background:var(--beige);
    color:black;
}
.main{
    margin-left:250px;
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}
.card{
    width:450px;
    background:#111;
    padding:40px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.2);
}
.card h2{
    color:var(--beige);
    margin-bottom:25px;
    text-align:center;
}
.card label{
    display: block;
    color: var(--beige);
    margin-bottom: 5px;
}
.card input, .card textarea{
    width:100%;
    padding:14px;
    margin-bottom:20px;
    border:none;
    border-radius:12px;
    background:#1c1c1c;
    color:white;
    font-family:Poppins, sans-serif;
}
.card textarea{
    resize: none;
    height: 100px;
}
.btn{
    padding:12px 20px;
    background:var(--beige);
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    color:black;
    width:100%;
}
.btn-danger{
    background:#2a1b1b;
    color:#ff6b6b;
    border:1px solid rgba(255,107,107,0.2);
    margin-top:10px;
    text-align:center;
    text-decoration:none;
    display:block;
}
.btn-danger:hover{
    background:red;
    color:white;
}
@media(max-width:768px){
    body{flex-direction:column;}
    .sidebar{width:100%; height:auto; position:relative;}
    .main{margin-left:0;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Lady-Home</h2>
    <a href="admin.php">Profile</a>
    <a href="employee.php">Employee</a>
    <a class="active-link" href="services.php">Services</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="card">
        <h2>Edit Service</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
            
            <label>Service Name:</label>
            <input type="text" name="s_name" value="<?php echo htmlspecialchars($service['s_name']); ?>" required>
            
            <label>Description:</label>
            <textarea name="s_description" required><?php echo htmlspecialchars($service['s_description']); ?></textarea>
            
            <label>Price ($):</label>
            <input type="number" name="price" value="<?php echo $service['price']; ?>" required>

            <button class="btn" type="submit" name="update_service">Save Changes</button>
            <a href="services.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>