<?php
include "includes/header.php";
include "includes/db.php";

$id = $_GET['id'];
$res = mysqli_query($conn,"SELECT * FROM reservations WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['submit'])){
    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $car_id = $_POST['car_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    mysqli_query($conn,"UPDATE reservations SET user_name='$name',user_email='$email',
                 car_id='$car_id',start_date='$start_date',end_date='$end_date' WHERE id=$id");
    echo "<p style='color:green;'>The reservation is updated Successfully!</p>";
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM reservations WHERE id=$id"));
}
?>

<h2>Edit The Reservation</h2>
<form name="reservationForm" onsubmit="return validateReservationForm()" method="post">
    <input type="text" name="user_name" value="<?php echo $row['user_name']; ?>">
    <input type="email" name="user_email" value="<?php echo $row['user_email']; ?>">
    <select name="car_id">
        <?php
        $cars = mysqli_query($conn,"SELECT * FROM fleet");
        while($c = mysqli_fetch_assoc($cars)){
            $selected = $c['id']==$row['car_id'] ? "selected" : "";
            echo "<option value='{$c['id']}' $selected>{$c['car_name']} - {$c['car_type']}</option>";
        }
        ?>
    </select>
    <input type="date" name="start_date" value="<?php echo $row['start_date']; ?>">
    <input type="date" name="end_date" value="<?php echo $row['end_date']; ?>">
    <button type="submit" name="submit">Update The Reservation</button>
</form>

<?php include "includes/footer.php"; ?>
