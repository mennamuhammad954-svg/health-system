<?php
session_start();

function checkRole($roleRequired) {

    if (!isset($_SESSION['user_id'])) {
        header("Location: auth/login.php");
        exit();
    }

    $role = $_SESSION['role'];

    if ($role == "admin") {
        return true;
    }

    if ($role != $roleRequired) {
        die("<h2 style='color:red;text-align:center;'>Access Denied ❌</h2>");
    }

    return true;
}
?>