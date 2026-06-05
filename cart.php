<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.cart_id,
               cart.quantity,
               listings.title,
               listings.price
        FROM cart
        INNER JOIN listings
        ON cart.listing_id = listings.listing_id
        WHERE cart.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container mt-5">

    <h2 class="mb-4">Shopping Cart</h2>

    <?php

    $grand_total = 0;

    if($result->num_rows > 0):

    ?>

    <table class="table table-striped">

        <thead>

            <tr>
                <th>Listing</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

        </thead>

        <tbody>

        <?php while($item = $result->fetch_assoc()): ?>

            <?php
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
            ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($item['title']); ?>
                </td>

                <td>
                    R<?php echo number_format($item['price'],2); ?>
                </td>

                <td>
                    <?php echo $item['quantity']; ?>
                </td>

                <td>
                    R<?php echo number_format($total,2); ?>
                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <h4>
        Grand Total:
        R<?php echo number_format($grand_total,2); ?>
    </h4>

    <a href="checkout.php"
       class="btn btn-success">

       Proceed To Checkout

    </a>

    <?php else: ?>

        <div class="alert alert-info">
            Your cart is empty.
        </div>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>