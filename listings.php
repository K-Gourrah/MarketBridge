<?php

include 'includes/db.php';
include 'includes/header.php';

$sql = "SELECT listings.*, users.full_name
        FROM listings
        INNER JOIN users
        ON listings.user_id = users.user_id
        ORDER BY listings.created_at DESC";

$result = $conn->query($sql);

?>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Marketplace Listings
    </h2>

    <div class="row">

        <?php if($result->num_rows > 0): ?>

            <?php while($listing = $result->fetch_assoc()): ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($listing['title']); ?>
                            </h5>

                            <p class="card-text">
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

                            <a href="listing-details.php?id=<?php echo $listing['listing_id']; ?>"
                            class="btn btn-primary">

                             View Details

                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="alert alert-info">
                    No listings available.
                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>