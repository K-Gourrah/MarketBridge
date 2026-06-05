<?php

session_start();

include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $price = $_POST['price'];

    $sql = "INSERT INTO listings
            (user_id, title, description, category, price)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssd",
        $user_id,
        $title,
        $description,
        $category,
        $price
    );

    if ($stmt->execute()) {

        $message = "
        <div class='alert alert-success'>
            Listing Created Successfully
        </div>";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Add Listing</h3>
        </div>

        <div class="card-body">

            <?php echo $message; ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Title</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label>Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        required></textarea>
                </div>

                <div class="mb-3">
                    <label>Category</label>

                    <select
                        name="category"
                        class="form-select"
                        required>

                        <option>Products</option>
                        <option>Services</option>
                        <option>Second-Hand Goods</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Price</label>

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        class="form-control"
                        required>
                </div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Create Listing
                </button>

            </form>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>