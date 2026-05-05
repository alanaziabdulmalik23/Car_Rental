<?php include "includes/header.php"; ?>

<h2>Contact Us</h2>

<?php
if(isset($_POST['submit'])){
    echo "<p style='color:green;'>Thank you for contacting us.</p>";
}
?>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="message" placeholder="Message" required></textarea>
    <button type="submit" name="submit">Send</button>
</form>


<section class="team">
    <h2>Meet Our Team</h2>
    <ul>
         <li>Abdulmalik riyadh alanazi</li>
         <li>Talal Talea Al-Mutairi   </li>
         <li>Ibrahim Mufdi Matar  </li>
    </ul>
</section>

<?php include "includes/footer.php"; ?>
