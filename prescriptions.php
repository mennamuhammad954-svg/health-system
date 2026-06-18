<?php
session_start();

require_once "config/connection.php";
require_once "auth.php";

checkRole("doctor");

$db = new Database();
$conn = $db->connect();

/* =========================
   ➕ ADD PRESCRIPTION
========================= */
if (isset($_POST['add_prescription'])) {

    $sql = "INSERT INTO prescriptions(record_id, medication, dose, instructions)
            VALUES(:record_id, :medication, :dose, :instructions)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":record_id" => $_POST['record_id'],
        ":medication" => $_POST['medication'],
        ":dose" => $_POST['dose'],
        ":instructions" => $_POST['instructions']
    ]);
}

/* =========================
   📄 SHOW PRESCRIPTIONS
========================= */
$sql = "SELECT * FROM prescriptions";
$stmt = $conn->prepare($sql);
$stmt->execute();

$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prescriptions Module</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <h2>Prescriptions 💊</h2>

    <p>Welcome Doctor</p>

    <div class="links">
        <a href="home.php">Home</a>
        <a href="doctor.php">Doctor Dashboard</a>
        <a href="auth/logout.php" class="logout">Logout</a>
    </div>

    <hr>

    <!-- =========================
         ADD PRESCRIPTION FORM
    ========================== -->
    <h3>Add Prescription</h3>

    <form method="POST">

        <input type="text" name="record_id" placeholder="Record ID" required>

        <input type="text" name="medication" placeholder="Medication Name" required>

        <input type="text" name="dose" placeholder="Dose" required>

        <input type="text" name="instructions" placeholder="Instructions" required>

        <button type="submit" name="add_prescription">Add Prescription</button>

    </form>

    <hr>

    <!-- =========================
         SHOW PRESCRIPTIONS TABLE
    ========================== -->
    <h3>All Prescriptions</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Record ID</th>
            <th>Medication</th>
            <th>Dose</th>
            <th>Instructions</th>
        </tr>

        <?php foreach ($prescriptions as $p) { ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['record_id']; ?></td>
            <td><?php echo $p['medication']; ?></td>
            <td><?php echo $p['dose']; ?></td>
            <td><?php echo $p['instructions']; ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>