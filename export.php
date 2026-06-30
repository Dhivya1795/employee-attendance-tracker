<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$attendance = json_decode(file_get_contents("attendance.json"), true);

if (!empty($attendance)) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=attendance.csv");

    $output = fopen("php://output", "w");
    fputcsv($output, ["Username", "Date", "Status"]);

    foreach ($attendance as $username => $records) {
        foreach ($records as $record) {
            fputcsv($output, [$username, $record['date'], $record['status']]);
        }
    }
    fclose($output);
    exit;
}
echo "No attendance data available.";
