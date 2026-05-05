<?php
include "includes/header.php";
include "includes/db.php";

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM reservations WHERE id=$id");
    echo "<p style='color:red;'>Reservation Deleted</p>";
}

$reservations = mysqli_query($conn,"SELECT r.*, f.car_name, f.car_type 
                                   FROM reservations r JOIN fleet f ON r.car_id=f.id");?>
<h2>My Reservations</h2>
<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Car</th>
<th>Start</th>
<th>End</th>
<th>Actions</th>
</tr>
<?php while($r = mysqli_fetch_assoc($reservations)): ?>
<tr>
<td><?php echo $r['user_name']; ?></td>
<td><?php echo $r['user_email']; ?></td>
<td><?php echo $r['car_name']." - ".$r['car_type']; ?></td>
<td><?php echo $r['start_date']; ?></td>
<td><?php echo $r['end_date']; ?></td>
<td>
    <a href="edit_reservation.php?id=<?php echo $r['id']; ?>">Edit</a> | 
    <a href="my_reservations.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Are you sure from Deletion?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php include "includes/footer.php"; ?>
