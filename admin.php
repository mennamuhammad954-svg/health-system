<?php
require_once "auth/auth.php";
require_once "config/connection.php";

checkRole("admin");

$db = new Database();
$conn = $db->connect();

/* =========================
   👥 GET ALL USERS
========================= */
$sql = "SELECT * FROM users";
$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   ❌ DELETE USER
========================= */
if (isset($_GET['delete'])) {

    $sql = "DELETE FROM users WHERE id=:id";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":id" => $_GET['delete']
    ]);

    header("Location: admin.php");
    exit();
}

/* =========================
   🔁 UPDATE ROLE
========================= */
if (isset($_POST['update_role'])) {

    $sql = "UPDATE users SET role=:role WHERE id=:id";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":role" => $_POST['role'],
        ":id" => $_POST['id']
    ]);

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h2>Admin Dashboard 👨‍💼</h2>

    <p>Welcome Admin</p>

    <div class="links">
        <a href="home.php">Home</a>
        <a href="auth/logout.php" class="logout">Logout</a>
    </div>

    <hr>

    <!-- =========================
         USERS TABLE
    ========================== -->
    <h3>All Users</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php foreach ($users as $u) { ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['name']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><?php echo $u['role']; ?></td>
            <td>
                <a href="admin.php?delete=<?php echo $u['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <hr>

    <!-- =========================
         UPDATE ROLE FORM
    ========================== -->
    <h3>Update User Role</h3>

    <form method="POST">

        <input type="text" name="id" placeholder="User ID" required>

        <select name="role">
            <option value="admin">Admin</option>
            <option value="doctor">Doctor</option>
            <option value="patient">Patient</option>
        </select>

        <button type="submit" name="update_role">Update Role</button>

    </form>

</div>

</body>
</html>