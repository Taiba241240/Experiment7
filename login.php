<?php
session_start();

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "eventuser" && $password == "1234") {

        $_SESSION['user'] = $username;

        setcookie("user", $username, time() + 3600);

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Login Details!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>🎟️ Event Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>