<?php
session_start();
include('connect.php');

// 1. PROTECT ADMIN ACCESS
if(!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$sql_get = "SELECT appointment.*, services.s_name, services.price 
            FROM appointment
            LEFT JOIN services ON appointment.service_id = services.id 
            ORDER BY appointment.appointment_date ASC";
$result_appointments = mysqli_query($conn, $sql_get);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointments Management - Lady Home Salon</title>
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
    padding:40px;
}

.box{
    background:#111;
    padding:40px;
    border-radius:20px;
    border:1px solid rgba(232,220,207,.15);
    max-width:1100px;
    margin: 0 auto;
}

.box h2{
    color:var(--beige);
    margin-bottom:20px;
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
    text-align: left;
}

.profile-table td {
    padding: 20px 16px;
    border-bottom: 1px solid rgba(232,220,207,.1);
    color: #e0e0e0;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: bold;
    background: #2a2a1b;
    color: #ffcc00;
}

/* Style for the Delete Button */
.btn-delete {
    display: inline-block;
    padding: 8px 16px;
    background: transparent;
    color: #ff4d4d; /* Subtle red text */
    border: 1px solid rgba(255, 77, 77, 0.4); /* Border matching the text */
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-delete:hover {
    background: #ff4d4d;
    color: white; 
    border-color: #ff4d4d;
    box-shadow: 0 4px 12px rgba(255, 77, 77, 0.2); 
    transform: translateY(-1px);
}
@media(max-width:768px){
    body{flex-direction:column;}
    .sidebar{width:100%; height:auto; position:relative;}
    .main{margin-left:0; padding:20px;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Lady-Home</h2>
    <a href="admin.php">Profile</a>
    <a href="employee.php">Employee</a>
    <a href="services.php">Services</a>
    <a class="active-link" href="appointments.php">Appointments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="box">
        <h2>Appointments List</h2>
        <table class="profile-table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Service</th>
                    <th>Price</th>
                    <th>Appointment Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // This loops through every single row found inside your database table
                while($row = mysqli_fetch_assoc($result_appointments)) { 
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['customer_phone'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['s_name'] ?? 'Deleted Service'); ?></td>
                    <td><?php echo isset($row['price']) ? htmlspecialchars($row['price']) . ' $' : '-'; ?></td>
                    <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                    <td>
                        <span class="status-badge">
                            <?php echo htmlspecialchars($row['state'] ?? 'Pending'); ?>
                        </span>
                    </td>
                  <td>
    <a href="delete_appointment.php?id=<?php echo $row['id']; ?>" 
       class="btn-delete" 
       onclick="return confirm('Are you sure you want to delete this appointment?')">
       Delete
    </a>
</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>