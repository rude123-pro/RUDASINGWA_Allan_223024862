<?php 
include('db.php'); 
include('header.php'); 

if(isset($_POST['send_message'])) {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $loc = $_POST['location'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO contacts (fullname, email, phone, location, message) 
            VALUES ('$name', '$email', '$phone', '$loc', '$msg')";
    
    if($conn->query($sql)) {
        echo "<script>alert('Message sent to Allan! Thank you.');</script>";
    }
}
?>

<div class="container">
    <h2>Contact CLASSIC Hotel</h2>
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="location" placeholder="Your Location" required>
        <textarea name="message" placeholder="Your Message..." rows="5" required></textarea>
        
        <button type="submit" name="send_message" class="btn">SEND MESSAGE</button>
    </form>
</div>

<?php include('footer.php'); ?>