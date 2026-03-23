<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>User Profile 👤</h2>

    <p>Username: <?php echo $_SESSION['user']; ?></p>
    <p>This page is protected using session.</p>

    <a href="dashboard.php">Back to Dashboard</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>