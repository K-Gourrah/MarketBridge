<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: listings.php");
    exit();
}

$listing_id = (int)$_GET['id'];

$message = "";

if (
    isset($_POST['add_to_cart']) &&
    isset($_SESSION['user_id'])
) {

    $user_id = $_SESSION['user_id'];

    $check =
    $conn->prepare(
    "SELECT * FROM cart
     WHERE user_id = ?
     AND listing_id = ?");

    $check->bind_param(
        "ii",
        $user_id,
        $listing_id
    );

    $check->execute();

    $existing = $check->get_result();

    if ($existing->num_rows > 0) {

        $update =
        $conn->prepare(
        "UPDATE cart
         SET quantity = quantity + 1
         WHERE user_id = ?
         AND listing_id = ?");

        $update->bind_param(
            "ii",
            $user_id,
            $listing_id
        );

        $update->execute();

    } else {

        $insert =
        $conn->prepare(
        "INSERT INTO cart
        (user_id, listing_id, quantity)
        VALUES (?, ?, 1)");

        $insert->bind_param(
            "ii",
            $user_id,
            $listing_id
        );

        $insert->execute();
    }

    $message =
    "<div class='alert alert-success'>
        Item added to cart.
    </div>";
}

$sql =
"SELECT listings.*, users.full_name
 FROM listings
 INNER JOIN users
 ON listings.user_id = users.user_id
 WHERE listing_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $listing_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    header("Location: listings.php");
    exit();
}

$listing = $result->fetch_assoc();

include 'includes/header.php';

?>

<div class="container mt-5">

    <?php echo $message; ?>

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>
                <?php echo htmlspecialchars($listing['title']); ?>
            </h3>

        </div>

        <div class="card-body">

            <p>
                <strong>Description:</strong><br>
                <?php echo htmlspecialchars($listing['description']); ?>
            </p>

            <p>
                <strong>Category:</strong>
                <?php echo $listing['category']; ?>
            </p>

            <p>
                <strong>Price:</strong>
                R<?php echo number_format($listing['price'], 2); ?>
            </p>

            <p>
                <strong>Seller:</strong>
                <?php echo htmlspecialchars($listing['full_name']); ?>
            </p>

            <form method="POST">

                <button
                    type="submit"
                    name="add_to_cart"
                    class="btn btn-success">

                    Add To Cart

                </button>

                <a href="listings.php"
                   class="btn btn-secondary">

                    Back To Listings

                </a>

            </form>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>