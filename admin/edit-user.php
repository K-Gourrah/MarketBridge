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

    $role = $_POST['role'];

    $stmt = $conn->prepare(
    "UPDATE users
     SET role = ?
     WHERE user_id = ?");

    $stmt->bind_param(
    "si",
    $role,
    $id);

    $stmt->execute();

    header("Location: users.php");
    exit();
}

$stmt = $conn->prepare(
"SELECT * FROM users
 WHERE user_id = ?");

$stmt->bind_param("i",$id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

include '../includes/header.php';

?>

<div class="container mt-5">

    <h2>Edit User</h2>

    <form method="POST">

        <div class="mb-3">

            <label>User Role</label>

            <select
                name="role"
                class="form-control">

                <option value="Buyer"
                <?php if($user['role']=="Buyer") echo "selected"; ?>>
                    Buyer
                </option>

                <option value="Seller"
                <?php if($user['role']=="Seller") echo "selected"; ?>>
                    Seller
                </option>

                <option value="Admin"
                <?php if($user['role']=="Admin") echo "selected"; ?>>
                    Admin
                </option>

            </select>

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