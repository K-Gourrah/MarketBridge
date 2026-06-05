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

if(isset($_GET['delete'])){

    $listing_id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
    "DELETE FROM listings
     WHERE listing_id = ?");

    $stmt->bind_param(
    "i",
    $listing_id);

    $stmt->execute();

    header("Location: listings.php");
    exit();
}

include '../includes/header.php';

$result = $conn->query(
"SELECT listing_id,
        title,
        category,
        price
 FROM listings
 ORDER BY listing_id ASC");

?>

<div class="container mt-5">

    <h2>Manage Listings</h2>

    <table class="table table-striped">

        <thead>

            <tr>

                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($listing = $result->fetch_assoc()): ?>

            <tr>

                <td><?php echo $listing['listing_id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($listing['title']); ?>
                </td>

                <td>
                    <?php echo $listing['category']; ?>
                </td>

                <td>
                    R<?php echo number_format($listing['price'],2); ?>
                </td>

                <td>

                    <a href="edit-listing.php?id=<?php echo $listing['listing_id']; ?>"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="listings.php?delete=<?php echo $listing['listing_id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this listing?')">

                        Delete

                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php include '../includes/footer.php'; ?>