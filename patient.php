<?php
require_once "auth/auth.php";
require_once "config/connection.php";

checkRole("patient");

$db = new Database();
$conn = $db->connect();

/* =========================
   📄 MEDICAL RECORDS
========================= */
$sql = "SELECT * FROM medical_records WHERE patient_id=:id";
$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $_SESSION['user_id']
]);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   💊 PRESCRIPTIONS
========================= */
$sql2 = "SELECT * FROM prescriptions";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute();

$prescriptions = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h2>Patient Dashboard 👤</h2>

    <p>Welcome Patient</p>

    <div class="links">
        <a href="home.php">Home</a>
        <a href="auth/logout.php" class="logout">Logout</a>
    </div>

    <hr>

    <!-- =========================
         MEDICAL RECORDS
    ========================== -->
    <h3>My Medical Records</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Doctor ID</th>
            <th>Diagnosis</th>
            <th>Notes</th>
        </tr>

        <?php foreach ($records as $r) { ?>
        <tr>
            <td><?php echo $r['id']; ?></td>
            <td><?php echo $r['doctor_id']; ?></td>
            <td><?php echo $r['diagnosis']; ?></td>
            <td><?php echo $r['notes']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <hr>

    <!-- =========================
         PRESCRIPTIONS
    ========================== -->
    <h3>Prescriptions 💊</h3>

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