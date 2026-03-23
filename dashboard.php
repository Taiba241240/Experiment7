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
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Event Dashboard 🎉</h2>

    <p>Welcome, <?php echo $_SESSION['user']; ?> 👋</p>
    <p>You are logged in to the event portal.</p>

    <?php
    if(isset($_COOKIE['user'])) {
        echo "<p>Cookie User: " . $_COOKIE['user'] . "</p>";
    }
    ?>

    <a href="profile.php">Go to Profile</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html> 