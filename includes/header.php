<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isAdminPage = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$basePath = $isAdminPage ? '../' : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="<?php echo $basePath; ?>assets/css/style.css">
</head>

<body>

<main>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand"
           href="<?php echo $basePath; ?>index.php">
            MarketBridge
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?php echo $basePath; ?>index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?php echo $basePath; ?>listings.php">
                        Browse Listings
                    </a>
                </li>

                <?php if(isset($_SESSION['user_id'])): ?>

                    <?php if($_SESSION['role'] == 'Admin'): ?>

                        <li class="nav-item">
                            <a class="nav-link"
                               href="<?php echo $basePath; ?>admin/dashboard.php">
                                Admin Dashboard
                            </a>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a class="nav-link"
                               href="<?php echo $basePath; ?>dashboard.php">
                                Dashboard
                            </a>
                        </li>

                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?php echo $basePath; ?>cart.php">
                            Cart
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?php echo $basePath; ?>logout.php">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?php echo $basePath; ?>login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?php echo $basePath; ?>register.php">
                            Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>
</nav>