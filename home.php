<?php
session_start();
?>

<h2>Welcome <?php echo $_SESSION['name'] ?? 'Guest'; ?> 👋</h2>

<a href="auth/logout.php">Logout</a>