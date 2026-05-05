<?php session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tuwaiq Cars Website </title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/script.js"></script>
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="fleet.php">Our Fleet</a>
    <a href="add_reservation.php">Add New Reservation</a>
    <a href="my_reservations.php">All Reservations</a>
    <a href="about.html">About</a>
    <a href="contact.php">Contact</a>
    <?php if(isset($_SESSION['admin_username'])): ?>
        <span style="color:white;margin-left:20px;">Wellcome <?php echo $_SESSION['admin_username']; ?></span>
        <a href="logout.php" style="float:right;background-color:#e53935;">Logout</a>
    <?php else: ?>
        <a href="admin_login.php" style="float:right;">Login</a>
    <?php endif; 
    ?>
</nav>
<hr>
