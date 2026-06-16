<?php
session_start();
include('connect.php');

if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

/* UPDATE PROFILE */
if(isset($_POST['update'])){

    $newname = mysqli_real_escape_string($conn, $_POST['name_user']);
    $newpass = mysqli_real_escape_string($conn, $_POST['pass_user']);

    $sql_update = "UPDATE user 
                   SET name_user='$newname',
                       pass_user='$newpass'
                   WHERE id='$id'";

    mysqli_query($conn, $sql_update);

    $_SESSION['name_user'] = $newname;

    echo "<script>
        alert('Profile updated successfully!');
        window.location.href='admin.php';
    </script>";
}

/* GET USER DATA */
$sql = "SELECT * FROM user WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - Lady Home Salon</title>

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

/* SIDEBAR */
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

.sidebar a:hover{
    background:var(--beige);
    color:black;
}

/* MAIN */
.main{
    margin-left:250px;
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

/* CARD */
.card{
    width:450px;
    background:#111;
    padding:30px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.2);
}

.card h2{
    color:var(--beige);
    margin-bottom:20px;
    text-align:center;
}

/* INFO */
.info{
    margin-bottom:20px;
}

.info p{
    margin:10px 0;
    color:#ccc;
}

.info b{
    color:var(--beige);
}

/* BUTTON */
.btn{
    width:100%;
    padding:12px;
    background:var(--beige);
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
}

/* POPUP */
.popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.7);
    display:none;
    justify-content:center;
    align-items:center;
}

.popup-content{
    background:#111;
    padding:30px;
    border-radius:15px;
    width:350px;
    border:1px solid rgba(232,220,207,.2);
}

.popup-content h2{
    color:var(--beige);
    margin-bottom:15px;
}

.popup-content input{
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border:none;
    border-radius:8px;
    background:#1c1c1c;
    color:white;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{flex-direction:column;}
    .sidebar{width:100%; height:auto; position:relative;}
    .main{margin-left:0;}
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Lady-Home</h2>
    <a class="active-link" href="admin.php">Profile</a>
    <a href="employee.php">Employee</a>
     <a href="services.php">Services</a>
     <a href="appointments.php">Appointments</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="card">

        <h2>My Profile</h2>

        <div class="info">
            <p><b>Name:</b> <?php echo $user['name_user']; ?></p>
            <p><b>Password:</b> ******</p>
            <p><b>Type:</b> <?php echo $user['type']; ?></p>
        </div>

        <button class="btn" onclick="openPopup()">Edit Profile</button>

    </div>

</div>

<!-- POPUP -->
<div class="popup" id="popup">

    <div class="popup-content">

        <h2>Edit Profile</h2>

        <form method="POST">

            <input type="text" name="name_user"
                   value="<?php echo $user['name_user']; ?>" required>

            <input type="text" name="pass_user"
                   value="<?php echo $user['pass_user']; ?>" required>

            <button class="btn" type="submit" name="update">Save</button>

        </form>

        <button class="btn" style="margin-top:10px;background:#333;color:white;" onclick="closePopup()">
            Close
        </button>

    </div>

</div>

<script>

function openPopup(){
    document.getElementById("popup").style.display = "flex";
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}

</script>

</body>
</html>