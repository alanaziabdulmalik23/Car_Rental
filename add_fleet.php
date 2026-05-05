<?php 
include "includes/header.php";
include "includes/db.php";

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$message = "";
if(isset($_POST['submit'])){
    $car_name = $_POST['car_name'];
    $car_type = $_POST['car_type'];
    $seats = $_POST['seats'];
    $price = $_POST['price_per_day'];
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if($car_name && $car_type && $seats && $price && $image){
        move_uploaded_file($tmp_name,"assets/images/$image");
        $sql = "INSERT INTO fleet (car_name,car_type,seats,price_per_day,image)
                VALUES ('$car_name','$car_type','$seats','$price','$image')";
        mysqli_query($conn,$sql);
        $message = "Fleet is added successfully!";
    } else {
        $message = "please you must fill all fields & select image.";
    }
}
?>

<h2>Add New Fleet</h2>
<p>Welcome <?php echo $_SESSION['admin_username']; ?></p>
<?php if($message) echo "<p style='color:green;'>$message</p>"; ?>

<form name="fleetForm" onsubmit="return validateFleetForm()" method="post" enctype="multipart/form-data">
    <input type="text" name="car_name" placeholder="Car Name">
    <input type="text" name="car_type" placeholder="Car Type">
    <input type="number" name="seats" placeholder="Seats">
    <input type="number" step="0.01" name="price_per_day" placeholder="Price per Day">
    <input type="file" name="image">
    <button type="submit" name="submit">Add Fleet</button>
</form>

<?php include "includes/footer.php"; ?>
