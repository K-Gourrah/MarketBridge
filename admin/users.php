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

    $user_id = (int)$_GET['delete'];

    if($user_id != $_SESSION['user_id']){

        $stmt = $conn->prepare(
        "DELETE FROM users
         WHERE user_id = ?");

        $stmt->bind_param("i",$user_id);
        $stmt->execute();
    }

    header("Location: users.php");
    exit();
}

include '../includes/header.php';

$result = $conn->query(
"SELECT user_id,
        full_name,
        email,
        role
 FROM users
 ORDER BY user_id ASC");

?>

<div class="container mt-5">

    <h2>Manage Users</h2>

    <table class="table table-striped">

        <thead>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($user = $result->fetch_assoc()): ?>

            <tr>

                <td><?php echo $user['user_id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($user['full_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user['email']); ?>
                </td>

                <td>
                    <?php echo $user['role']; ?>
                </td>

                <td>

                    <a href="edit-user.php?id=<?php echo $user['user_id']; ?>"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <?php if($user['user_id'] != $_SESSION['user_id']): ?>

                    <a href="users.php?delete=<?php echo $user['user_id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this user?')">

                        Delete

                    </a>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php include '../includes/footer.php'; ?>