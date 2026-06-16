<?php 
session_start();
include('connect.php');
$sql_public = "SELECT * FROM services";
$result_public = mysqli_query($conn, $sql_public);

if (isset($_POST['book_now'])) {
    
    // Sanitize and escape string inputs
    $customer_name    = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    
    $service_id       = intval($_POST['service_id']);
    $employee_id      = intval($_POST['employee_id']);
    
   $customer_phone   = preg_replace('/[^0-7]*/', '', $_POST['customer_phone']); 
    $customer_phone   = intval($customer_phone);

    $sql = "INSERT INTO appointment (customer_name, appointment_date, service_id, employee_id, customer_phone)
            VALUES ('$customer_name', '$appointment_date', $service_id, $employee_id, $customer_phone)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Appointment added successfully!');
                window.location.href = 'home.php';
              </script>";
        exit();
    } else {
        // Displays the exact database error if the insertion fails
        echo "<script>alert('Database Error: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lady-Home Salon</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Lady-Home Salon</div>

    <nav>
        <ul>
            <li><a href="#services">Services</a></li>
            <li><a href="#booking">Booking</a></li>
            <li><a href="#contact">Contact</a></li>
             <li><a href="login.php" target="_blank">LogIn</a></li>
        </ul>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">

        <h1>Lady-Home Salon</h1>

        <p>
            Professional beauty services for modern women.
            Hair styling, makeup, skincare and nail care — all in one place.
        </p>

        <a href="#booking" class="btn">Book Appointment</a>

    </div>
</section>

<!-- STATS -->
<section class="stats">

    <div>
        <h2>1500+</h2>
        <p>Happy Clients</p>
    </div>

    <div>
        <h2>20+</h2>
        <p>Experts</p>
    </div>

   <div>
    <h2>
        <?php 
        $sql_count = "SELECT id FROM services";
        $result_count = mysqli_query($conn, $sql_count);
        echo mysqli_num_rows($result_count) ; 
        ?>
    </h2>
    <p>Services</p>
</div>

    <div>
        <h2>5+</h2>
        <p>Years Experience</p>
    </div>

</section>

<!-- SERVICES -->
<section class="services" id="services">

    <h2 class="title">Our Services</h2>

    <div class="service-container">

        <?php 
        if(mysqli_num_rows($result_public) > 0) {
            while($service = mysqli_fetch_assoc($result_public)) { 
        ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($service['s_name']); ?></h3>
                <p><?php echo htmlspecialchars($service['s_description']); ?></p>
                <span class="price-tag" style="color: var(--beige); font-weight: bold; display: block; margin-top: 10px;">
                    <?php echo $service['price']; ?> $
                </span>
            </div>
        <?php 
            } 
        } else {
            echo "<p style='text-align:center; width:100%; color:#ccc;'>No services available at the moment.</p>";
        }
        ?>

    </div>

</section>
<!-- BOOKING -->
<section class="booking" id="booking">

    <h2 class="title">Book Appointment</h2>

    <form action="home.php" method="POST">

        <input type="text" name="customer_name" placeholder="Full Name" required>
        
        <input type="tel" name="customer_phone" placeholder="Phone Number" required>

        <select name="service_id" required>
            <option value="">Select Service</option>
            <?php 
            $sql_select = "SELECT id, s_name FROM services";
            $result_select = mysqli_query($conn, $sql_select);
            while($service = mysqli_fetch_assoc($result_select)) { 
            ?>
                <option value="<?php echo $service['id']; ?>">
                    <?php echo htmlspecialchars($service['s_name']); ?>
                </option>
            <?php } ?>
        </select>

        <select name="employee_id" required>
            <option value="">Select Employee / Stylist</option>
            <?php 
            $sql_emp = "SELECT id, name_user, specialty FROM user WHERE type='employee'";
            $result_emp = mysqli_query($conn, $sql_emp);
            
            while($emp = mysqli_fetch_assoc($result_emp)) { 
                $display_text = $emp['name_user'] . " - " . $emp['specialty'];
            ?>
                <option value="<?php echo $emp['id']; ?>">
                    <?php echo htmlspecialchars($display_text); ?>
                </option>
            <?php } ?>
        </select>

        <input type="date" name="appointment_date" required>

        <input type="submit" name="book_now" value="Book Now">

    </form>

</section>


<footer id="contact">

    <div class="footer-container">

        <div class="footer-box">
            <h2>Lady-Home Salon</h2>
            <p class="tagline">Your beauty, our passion.</p>
        </div>

        <div class="footer-box">
            <h3>Contact</h3>
            <p>📍 123 Beauty Street, City</p>
            <p>📞 +962 7XX XXX XXX</p>
            <p>📧 info@ladyhomesalon.com</p>
        </div>

        <div class="footer-box">
            <h3>Opening Hours</h3>
            <p>Mon - Fri: 9AM - 10PM</p>
            <p>Saturday: 10AM - 11PM</p>
            <p>Sunday: Closed</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Lady-Home Salon. All Rights Reserved.</p>
    </div>

</footer>

</body>
</html>