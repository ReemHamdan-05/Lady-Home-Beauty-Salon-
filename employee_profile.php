<?php
session_start();
include('connect.php');

if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'employee') {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

/* UPDATE PROFILE */
if(isset($_POST['update'])){

    $newname  = mysqli_real_escape_string($conn, $_POST['name_user']);
    $newpass  = mysqli_real_escape_string($conn, $_POST['pass_user']);
    $newspec  = mysqli_real_escape_string($conn, $_POST['specialty']); // Added Specialty Capture

    // Added specialty to the UPDATE query statement
    $sql_update = "UPDATE user 
                   SET name_user='$newname',
                       pass_user='$newpass',
                       specialty='$newspec'
                   WHERE id='$id'";

    mysqli_query($conn, $sql_update);

    $_SESSION['name_user'] = $newname;

    echo "<script>
        alert('Profile updated successfully!');
        window.location.href='employee_profile.php';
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
    transition: background 0.3s ease;
}

.btn:hover{
    background: #d4c4b5;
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
    z-index: 1000;
}

.popup-content{
    background:#111;
    padding:30px;
    border-radius:15px;
    width:380px;
    border:1px solid rgba(232,220,207,.2);
}

.popup-content h2{
    color:var(--beige);
    margin-bottom:20px;
}

/* CUSTOM POPUP DESIGN FOR FORMS */
.popup-content label {
    display: block;
    font-size: 0.85rem;
    color: var(--beige);
    margin-bottom: 6px;
    margin-top: 12px;
    font-weight: 500;
}

.popup-content input, 
.popup-content select {
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:1px solid rgba(232,220,207,.1);
    border-radius:8px;
    background:#1c1c1c;
    color:white;
    font-size:0.95rem;
    outline: none;
    transition: border-color 0.3s ease;
}

.popup-content input:focus, 
.popup-content select:focus {
    border-color: var(--beige);
}

/* DROPDOWN OPTIONS FIX FOR BROWSERS */
.popup-content select option {
    background: #1c1c1c;
    color: white;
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

<div class="sidebar">
    <h2>Lady-Home</h2>
    <a class="active-link" href="employee_profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="card">
        <h2>My Profile</h2>
        <div class="info">
            <p><b>Name:</b> <?php echo htmlspecialchars($user['name_user']); ?></p>
            <p><b>Password:</b> ******</p>
            <p><b>Type:</b> <?php echo htmlspecialchars($user['type']); ?></p>
            <p><b>Specialty:</b> <?php echo htmlspecialchars($user['specialty'] ?? 'None Assigned'); ?></p>
        </div>
        <button class="btn" onclick="openPopup()">Edit Profile</button>
    </div>
</div>

<div class="popup" id="popup">
    <div class="popup-content">
        <h2>Edit Profile</h2>
        <form method="POST">
            
            <label>Full Name</label>
            <input type="text" name="name_user" value="<?php echo htmlspecialchars($user['name_user']); ?>" required>

            <label>Password</label>
            <input type="text" name="pass_user" value="<?php echo htmlspecialchars($user['pass_user']); ?>" required>

            <label for="specialty">Specialty</label>
            <select name="specialty" required>
                <option value="">-- Select Specialty --</option>
                <?php 
                $sql_services = "SELECT s_name FROM services ORDER BY s_name ASC";
                $result_services = mysqli_query($conn, $sql_services);
                
                while($service = mysqli_fetch_assoc($result_services)) { 
                    $selected = ($user['specialty'] == $service['s_name']) ? 'selected' : '';
                    ?>
                    <option value="<?php echo htmlspecialchars($service['s_name']); ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($service['s_name']); ?>
                    </option>
                <?php } ?>
            </select>
            
            <button class="btn" type="submit" name="update" style="margin-top:10px;">Save Changes</button>
        </form>

        <button class="btn" style="margin-top:10px; background:#333; color:white;" onclick="closePopup()">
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