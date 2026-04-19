<?php
session_start();
include('db.php');
include('header.php');

if(isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password']; 

    $query = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = $conn->query($query);

    if($result->num_rows > 0) {
        $_SESSION['admin_user'] = $user;
        header("Location: view_orders.php");
    } else {
        echo "<script>alert('Invalid Login, Allan! Please check your credentials.');</script>";
    }
}
?>

<div class="container" style="max-width: 400px;">
    <h2 style="text-align: center;">Admin Login</h2>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="admin" required>
        
        <label>Password</label>
        <input type="password" name="password" placeholder="123" required>
        
        <button type="submit" name="login" class="btn">LOGIN</button>
    </form>
</div>

<?php include('footer.php'); ?>