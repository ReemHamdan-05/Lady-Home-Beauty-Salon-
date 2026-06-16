<?php
session_start();
include('connect.php');

if(!isset($_SESSION['id']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if(isset($_POST['update'])){

    $id = $_POST['id'];
    $name = $_POST['name_user'];
    $phone = $_POST['phone_number'];
    $specialty = $_POST['specialty'];
    $type = $_POST['type'];

    mysqli_query($conn, "UPDATE user SET 
        name_user='$name',
        phone_number='$phone',
        specialty='$specialty',
        type='$type'
        WHERE id='$id'");
}


$sql = "SELECT * FROM user";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Management</title>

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

.main{
    margin-left:250px;
    padding:40px;
    width:100%;
}

.box{
    background:#111;
    padding:40px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.15);
}

/* ADD BUTTON CONTAINER DESIGN */
.add-btn-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.profile-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.profile-table th {
    color: var(--beige);
    padding: 16px;
    border-bottom: 2px solid rgba(232,220,207,.2);
}

.profile-table td {
    padding: 20px 16px;
    border-bottom: 1px solid rgba(232,220,207,.1);
}

.btn{
    background:var(--beige);
    color:black;
    padding:10px 20px;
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
    background:red;
    color:white;
}

.popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.85);
    display:none;
    justify-content:center;
    align-items:center;
}

.popup-content{
    background:#111;
    padding:40px;
    border-radius:20px;
    width:100%;
    max-width:450px;
}

.popup-content input{
    width:100%;
    padding:14px;
    margin-bottom:20px;
    border:none;
    border-radius:12px;
    background:#1c1c1c;
    color:white;
}

</style>
</head>

<body>

<div class="sidebar">
    <h2>Lady-Home</h2>
    <a href="admin.php">Profile</a>
    <a href="employee.php" class="active-link">Employee</a>
    <a href="services.php">Services</a>
    <a href="appointments.php">Appointments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="add-btn-container">
    <a class="btn" type="button" href="add_employee.php">Add Employee</a>
</div>

<div class="box">

<h2 style="color:#E8DCCF;">Employee Management</h2>

<table class="profile-table">

<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Specialty</th>
    <th>Type</th>
    <th>Actions</th>
</tr>


<?php while($user = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $user['name_user']; ?></td>
    <td><?php echo $user['phone_number']; ?></td>
    <td><?php echo $user['specialty']; ?></td>
    <td><?php echo $user['type']; ?></td>

    <td>

        <button class="btn"
        onclick="openEdit(
            '<?php echo $user['id']; ?>',
            '<?php echo $user['name_user']; ?>',
            '<?php echo $user['phone_number']; ?>',
            '<?php echo $user['specialty']; ?>',
            '<?php echo $user['type']; ?>'
        )">
        Edit
        </button>
<a href="delete_user.php?id=<?php echo $user['id']; ?>"
   class="btn btn-danger"
   onclick="return confirm('Are you sure?')">
    Delete
</a>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>

<div id="popup" class="popup">

<div class="popup-content">

<h2 style="color:#E8DCCF;">Edit Profile</h2>

<form method="POST">

<input type="hidden" name="id" id="eid">
<label>Name:</label>
<input type="text" name="name_user" id="ename">
<label>Phone Number:</label>
<input type="text" name="phone_number" id="ephone">
<label>Specialty:</label>   
<input type="text" name="specialty" id="especialty">
<label>Type:</label>
<input type="text" name="type" id="etype">

<button class="btn" type="submit" name="update">Save</button>
<button class="btn btn-danger" type="button" onclick="closeEdit()">Close</button>

</form>

</div>

</div>

<script>

function openEdit(id,name,phone,specialty,type){

    document.getElementById("popup").style.display="flex";

    document.getElementById("eid").value=id;
    document.getElementById("ename").value=name;
    document.getElementById("ephone").value=phone;
    document.getElementById("especialty").value=specialty;
    document.getElementById("etype").value=type;
}

function closeEdit(){
    document.getElementById("popup").style.display="none";
}

</script>

</body>
</html>