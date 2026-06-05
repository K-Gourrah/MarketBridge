<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>
                Welcome,
                <?php echo $_SESSION['full_name']; ?>
            </h2>

            <p>
                Role:
                <strong>
                    <?php echo $_SESSION['role']; ?>
                </strong>
            </p>

            <hr>

            <div class="d-grid gap-2">

                <a href="add-listing.php"
                   class="btn btn-success">

                    Add Listing

                </a>

                <a href="listings.php"
                   class="btn btn-primary">

                    View Listings

                </a>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>