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

$userCount =
$conn->query(
"SELECT COUNT(*) AS total
 FROM users")
->fetch_assoc()['total'];

$listingCount =
$conn->query(
"SELECT COUNT(*) AS total
 FROM listings")
->fetch_assoc()['total'];

$orderCount =
$conn->query(
"SELECT COUNT(*) AS total
 FROM orders")
->fetch_assoc()['total'];

include '../includes/header.php';

?>

<div class="container mt-5">

    <h2 class="mb-4">
        Admin Dashboard
    </h2>

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card text-center shadow">

                <div class="card-body">

                    <h5>Total Users</h5>

                    <h2>
                        <?php echo $userCount; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center shadow">

                <div class="card-body">

                    <h5>Total Listings</h5>

                    <h2>
                        <?php echo $listingCount; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center shadow">

                <div class="card-body">

                    <h5>Total Orders</h5>

                    <h2>
                        <?php echo $orderCount; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow mb-3">

                <div class="card-body text-center">

                    <h5>Users</h5>

                    <a href="users.php"
                       class="btn btn-primary">

                        Manage Users

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow mb-3">

                <div class="card-body text-center">

                    <h5>Listings</h5>

                    <a href="listings.php"
                       class="btn btn-success">

                        Manage Listings

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow mb-3">

                <div class="card-body text-center">

                    <h5>Orders</h5>

                    <a href="orders.php"
                       class="btn btn-warning">

                        Manage Orders

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>