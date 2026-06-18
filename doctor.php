<?php
session_start();

require_once "config/connection.php";
require_once "auth.php";

checkRole("doctor");

$db = new Database();
$conn = $db->connect();

if (isset($_POST['add_record'])) {

    $sql = "INSERT INTO medical_records(patient_id, doctor_id, diagnosis, notes)
            VALUES(:patient_id, :doctor_id, :diagnosis, :notes)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":patient_id" => $_POST['patient_id'],
        ":doctor_id" => $_SESSION['user_id'],
        ":diagnosis" => $_POST['diagnosis'],
        ":notes" => $_POST['notes']
    ]);
}

$sql = "SELECT * FROM medical_records WHERE doctor_id=:id";
$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $_SESSION['user_id']
]);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <h2>Doctor Dashboard 👨‍⚕️</h2>

    <p>Welcome <?php echo $_SESSION['name']; ?></p>

    <div class="links">
        <a href="home.php">Home</a>
        <a href="prescriptions.php">Prescriptions</a>
        <a href="auth/logout.php" class="logout">Logout</a>
    </div>

    <hr>

    <h3>Add Medical Record</h3>

    <form method="POST">
        <input type="text" name="patient_id" placeholder="Patient ID" required>
        <input type="text" name="diagnosis" placeholder="Diagnosis" required>
        <input type="text" name="notes" placeholder="Notes" required>
        <button type="submit" name="add_record">Add Record</button>
    </form>

    <hr>

    <h3>My Medical Records</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Patient ID</th>
            <th>Diagnosis</th>
            <th>Notes</th>
        </tr>

        <?php foreach ($records as $r) { ?>
        <tr>
            <td><?php echo $r['id']; ?></td>
            <td><?php echo $r['patient_id']; ?></td>
            <td><?php echo $r['diagnosis']; ?></td>
            <td><?php echo $r['notes']; ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>