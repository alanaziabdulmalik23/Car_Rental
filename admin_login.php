<?php
include "includes/db.php";
session_start();
$message = "";

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM admins WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($res) > 0){
        $_SESSION['admin_username'] = $username;
        header("Location: fleet.php");
        exit();
    } else {
        $message = "invalid login!";
    }
}
?>

<h2>Admin Login</h2>
<?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
<form method="post">
    <input type="text" name="username" placeholder="user_name">
    <input type="password" name="password" placeholder="password">
    <button type="submit" name="submit">Login</button>
</form>
