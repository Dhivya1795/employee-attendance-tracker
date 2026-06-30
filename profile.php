<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="attendance.php">Attendance</a>
    <a href="profile.php">Profile</a>
    <a href="export.php">Export</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>User Profile</h2>
    <p><b>Username:</b> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><b>Role:</b> <?php echo $user['role']; ?></p>
</div>
</body>
</html>
