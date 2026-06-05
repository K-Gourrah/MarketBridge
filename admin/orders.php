<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'Admin'
) {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$result = $conn->query(
"SELECT *
 FROM orders
 ORDER BY order_date DESC");

?>

<div class="container mt-5">

    <h2>Manage Orders</h2>

    <table class="table table-striped">

        <thead>
            <tr>
                <th>Order ID</th>
                <th>Buyer ID</th>
                <th>Listing ID</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

        <?php while($order = $result->fetch_assoc()): ?>

            <tr>
                <td><?php echo $order['order_id']; ?></td>
                <td><?php echo $order['buyer_id']; ?></td>
                <td><?php echo $order['listing_id']; ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td>R<?php echo number_format($order['total_price'],2); ?></td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php include '../includes/footer.php'; ?>