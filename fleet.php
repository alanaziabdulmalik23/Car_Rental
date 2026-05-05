<?php 
include "includes/header.php";
include "includes/db.php";
?>

<h2>Our Fleet</h2>

<?php if(isset($_SESSION['admin_username'])): ?>
    <a href="add_fleet.php" style="background-color:#3949ab;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;">Add New Fleet</a>
<?php endif; ?>

<table>
<tr>
<th>Car Image</th>
<th>Car Name</th>
<th>Car Type</th>
<th>Car Seats</th>
<th>Car Price per Day</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM fleet");
while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><img src="assets/images/<?php echo $row['image']; ?>" width="120"></td>
<td><?php echo $row['car_name']; ?></td>
<td><?php echo $row['car_type']; ?></td>
<td><?php echo $row['seats']; ?></td>
<td><?php echo $row['price_per_day']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<?php include "includes/footer.php"; ?>
