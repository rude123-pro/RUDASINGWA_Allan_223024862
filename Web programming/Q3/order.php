<?php 
include('db.php'); 
include('header.php'); 

if(isset($_POST['submit_order'])) {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $menu = $_POST['menu'];
    $address = $_POST['address'];
    $date = $_POST['date'];

    $sql = "INSERT INTO orders (fullname, email, phone, menu_item, address, order_date) 
            VALUES ('$name', '$email', '$phone', '$menu', '$address', '$date')";
    
    if($conn->query($sql)) {
        echo "<script>alert('Order Successful! Allan\'s team will contact you.');</script>";
    }
}
?>

<div class="container">
    <h2>Place Your Order</h2>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" required>
        
        <label>Email</label>
        <input type="email" name="email" required>
        
        <label>Phone</label>
        <input type="text" name="phone" required>
        
        <label>Select Menu</label>
        <select name="menu">
            <option>Grilled Fish</option>
            <option>Fresh Juice</option>
            <option>Beef Steak</option>
            <option>Red Wine</option>
        </select>
        
        <label>Delivery Address</label>
        <textarea name="address" required></textarea>
        
        <label>Date</label>
        <input type="date" name="date" required>
        
        <button type="submit" name="submit_order" class="btn">ORDER NOW</button>
    </form>
</div>

<?php include('footer.php'); ?>