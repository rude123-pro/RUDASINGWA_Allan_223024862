<?php
session_start();
include('db.php');
include('header.php');


if(!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit();
}


$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Customer Orders Dashboard</h2>
        <a href="logout.php" style="color: red; font-weight: bold; text-decoration: none;">LOGOUT</a>
    </div>
    <p>Welcome back, <strong>Allan</strong>. Here are the latest orders:</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Item</th>
                <th>Address</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if($orders->num_rows > 0): ?>
                <?php while($row = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['fullname']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['menu_item']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['order_date']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">No orders found in database.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>