<?php
declare(strict_types=1);

// 1. Start a session: This is required to access the $_SESSION array
session_start();

// 2. SECURITY CHECK: If the user isn't logged in, redirect them
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Send them to login if they aren't authorized
    exit(); // Stop the script here
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <nav>
        <a href="logout.php">Logout</a>
    </nav>
</body>
</html>