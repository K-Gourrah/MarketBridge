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

$message = "";

if(isset($_POST['checkout'])) {

    $cart_sql = "SELECT cart.*, listings.price
                 FROM cart
                 INNER JOIN listings
                 ON cart.listing_id = listings.listing_id
                 WHERE cart.user_id = ?";

    $stmt = $conn->prepare($cart_sql);
    $stmt->bind_param("i",$user_id);
    $stmt->execute();

    $cart_items = $stmt->get_result();

    while($item = $cart_items->fetch_assoc()) {

        $total_price =
            $item['price'] * $item['quantity'];

        $insert =
        $conn->prepare(
        "INSERT INTO orders
        (buyer_id, listing_id, quantity, total_price)
        VALUES (?, ?, ?, ?)");

        $insert->bind_param(
        "iiid",
        $user_id,
        $item['listing_id'],
        $item['quantity'],
        $total_price);

        $insert->execute();
    }

    $clear =
    $conn->prepare(
    "DELETE FROM cart WHERE user_id = ?");

    $clear->bind_param("i",$user_id);
    $clear->execute();

    $message =
    "<div class='alert alert-success'>
        Order placed successfully.
     </div>";
}

include 'includes/header.php';

?>

<div class="container mt-5">

    <h2>Checkout</h2>

    <?php echo $message; ?>

    <div class="card">

        <div class="card-body">

            <p>
                Click the button below to complete
                your purchase.
            </p>

            <form method="POST">

                <button
                    type="submit"
                    name="checkout"
                    class="btn btn-success">

                    Complete Purchase

                </button>

            </form>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>