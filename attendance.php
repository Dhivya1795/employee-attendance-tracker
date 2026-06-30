<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
$user = $_SESSION['user'];

$attendanceFile = "attendance.json";
if (!file_exists($attendanceFile)) file_put_contents($attendanceFile, "{}");
$attendance = json_decode(file_get_contents($attendanceFile), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = date("Y-m-d H:i:s");
    $status = $_POST['status'];
    $attendance[$user['username']][] = ["date" => $date, "status" => $status];
    file_put_contents($attendanceFile, json_encode($attendance, JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance - Attendance System</title>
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
    <h2>Mark Attendance</h2>
    <form method="post">
        <select name="status">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit">Submit</button>
    </form>

    <h3>Your Attendance History</h3>
    <table>
        <tr><th>Date</th><th>Status</th></tr>
        <?php
        if (!empty($attendance[$user['username']])) {
            foreach ($attendance[$user['username']] as $entry) {
                $statusClass = strtolower($entry['status']);
                echo "<tr><td>{$entry['date']}</td><td class='{$statusClass}'>{$entry['status']}</td></tr>";
            }
        }
        ?>
    </table>
</div>
</body>
</html>
