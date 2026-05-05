<?php include "includes/header.php";
include "includes/db.php";

if(isset($_POST['submit'])){
    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $car_id = $_POST['car_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "INSERT INTO reservations (user_name,user_email,car_id,start_date,end_date)
            VALUES ('$name','$email','$car_id','$start_date','$end_date')";
    mysqli_query($conn,$sql);
    echo "<p style='color:green;'>New Reservation is Added Successfully!</p>";
}?>

<h2>Add Reservation</h2>
<form name="reservationForm" onsubmit="return validateReservationForm()" method="post">
    <input type="text" name="user_name" placeholder="Your Name">
    <input type="email" name="user_email" placeholder="Your Email">
    <select name="car_id">
        <option value="">Select Car</option>
        <?php
        $cars = mysqli_query($conn,"SELECT * FROM fleet");
        while($c = mysqli_fetch_assoc($cars)){
            echo "<option value='{$c['id']}'>{$c['car_name']} - {$c['car_type']}</option>";
        }
        ?>
    </select>
    Start date<input type="date" name="start_date">
    End date<input type="date" name="end_date">
    <button type="submit" name="submit">Add New Reservation</button>
</form>

<?php include "includes/footer.php"; ?>
