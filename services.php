<?php
session_start();
include('connect.php');

if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* ADD NEW SERVICE */
if(isset($_POST['add_service'])){
    $s_name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $s_description = mysqli_real_escape_string($conn, $_POST['s_description']);

    $sql= "INSERT INTO services (s_name, price, s_description) VALUES ('$s_name', '$price', '$s_description')";
    mysqli_query($conn, $sql);

    header("Location: services.php");
    exit();
}

/* GET ALL SERVICES */
$sql = "SELECT * FROM services";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services Management - Lady Home Salon</title>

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

.sidebar a:hover, .sidebar a.active-link{
    background:var(--beige);
    color:black;
}

/* MAIN */
.main{
    margin-left:250px;
    flex:1;
    padding:40px;
}

/* CONTAINER BOX */
.box{
    background:#111;
    padding:40px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.15);
    max-width:900px;
    margin: 0 auto 30px auto;
}

.box h2{
    color:var(--beige);
    margin-bottom:20px;
}

/* INLINE FORM FOR ADDING */
.add-form {
    display: flex;
    gap: 15px;
    align-items: flex-end;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    flex: 1;
}

.form-group label {
    color: var(--beige);
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.add-form input {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #1c1c1c;
    color: white;
}

/* TABLE */
.profile-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.profile-table th {
    color: var(--beige);
    padding: 16px;
    border-bottom: 2px solid rgba(232,220,207,.2);
    text-align: left;
}

.profile-table td {
    padding: 20px 16px;
    border-bottom: 1px solid rgba(232,220,207,.1);
    color: #e0e0e0;
}

/* BUTTONS */
.btn{
    padding:10px 20px;
    background:var(--beige);
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    color:black;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn:hover{
    background: #dfd2c3;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{flex-direction:column;}
    .sidebar{width:100%; height:auto; position:relative;}
    .main{margin-left:0; padding:20px;}
    .add-form {flex-direction: column; gap: 10px;}
    .add-form .btn {width: 100%;}
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Lady-Home</h2>
    <a href="admin.php">Profile</a>
    <a href="employee.php">Employee</a>
    <a class="active-link" href="services.php">Services</a>
    <a href="appointments.php">Appointments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="box">
        <h2>Add New Service</h2>
        <form method="POST" class="add-form">
            <div class="form-group">
                <label>Service Name:</label>
                <input type="text" name="s_name" placeholder="e.g., Hair Styling" required>
            </div>
            <div class="form-group">
                <label>Price ($):</label>
                <input type="number" name="price" placeholder="e.g., 50" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <input type="text" name="s_description" placeholder="e.g., Professional hair styling service" required>
            </div>

            <button class="btn" type="submit" name="add_service">Add</button>
        </form>
    </div>

    <div class="box">
        <h2>Services Catalog</h2>
        <table class="profile-table">
            <tr>
                <th>Service Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>

            <?php while($service = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $service['s_name']; ?></td>
                <td><?php echo $service['price']; ?> $</td>
                <td><?php echo $service['s_description']; ?></td>
                <td>
                    <a href="edit_service.php?id=<?php echo $service['id']; ?>" class="btn">Edit</a>
                    <a href="delete_service.php?id=<?php echo $service['id']; ?>" 
                    class="btn" onclick="return confirm('Are you sure?')">Delete</a>
                </td>   
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>