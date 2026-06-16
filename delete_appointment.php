<?php
session_start();
include('connect.php');

if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    die("Error: Access denied. You must be logged in as an admin.");
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: The delete page did not receive an ID. Look at your URL bar, is 'id=' empty?");
}

$appointment_id = intval($_GET['id']);

$sql_delete = "DELETE FROM appointment WHERE id = $appointment_id";

if (mysqli_query($conn, $sql_delete)) {
    
    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Appointment deleted successfully!');
                window.location.href = 'appointments.php';
              </script>";
        exit();
    } else {
        $sql_alt = "DELETE FROM appointment WHERE appointment_id = $appointment_id";
        
        if (mysqli_query($conn, $sql_alt) && mysqli_affected_rows($conn) > 0) {
            echo "<script>
                    alert('Appointment deleted successfully via alternative ID configuration!');
                    window.location.href = 'appointments.php';
                  </script>";
            exit();
        } else {
            die("Error: The query ran cleanly, but zero rows were removed. This means there is no appointment in your database table with an ID matching: " . $appointment_id);
        }
    }
} else {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>