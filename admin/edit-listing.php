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

$id = (int)$_GET['id'];

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $stmt = $conn->prepare(
    "UPDATE listings
     SET title=?,
         description=?,
         category=?,
         price=?
     WHERE listing_id=?");

    $stmt->bind_param(
    "sssdi",
    $title,
    $description,
    $category,
    $price,
    $id);

    $stmt->execute();

    header("Location: listings.php");
    exit();
}

$stmt = $conn->prepare(
"SELECT * FROM listings
 WHERE listing_id = ?");

$stmt->bind_param("i",$id);
$stmt->execute();

$listing =
$stmt->get_result()->fetch_assoc();

include '../includes/header.php';

?>

<div class="container mt-5">

    <h2>Edit Listing</h2>

    <form method="POST">

        <div class="mb-3">

            <label>Title</label>

            <input
                type="text"
                name="title"
                class="form-control"
                value="<?php echo htmlspecialchars($listing['title']); ?>"
                required>

        </div>

        <div class="mb-3">

            <label>Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
                required><?php echo htmlspecialchars($listing['description']); ?></textarea>

        </div>

        <div class="mb-3">

            <label>Category</label>

            <select
                name="category"
                class="form-control">

                <option value="Products"
                <?php if($listing['category']=="Products") echo "selected"; ?>>
                    Products
                </option>

                <option value="Services"
                <?php if($listing['category']=="Services") echo "selected"; ?>>
                    Services
                </option>

                <option value="Second-Hand Goods"
                <?php if($listing['category']=="Second-Hand Goods") echo "selected"; ?>>
                    Second-Hand Goods
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label>Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                value="<?php echo $listing['price']; ?>"
                required>

        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-success">

            Save Changes

        </button>

    </form>

</div>

<?php include '../includes/footer.php'; ?>