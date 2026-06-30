<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = json_decode(file_get_contents("users.json"), true);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (!isset($users[$username])) {
        $users[$username] = ["username" => $username, "password" => $password, "role" => $role];
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
        $success = "User registered successfully! <a href='index.php'>Login here</a>";
    } else {
        $error = "Username already exists!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Login</a>
    <a href="register.php">Register</a>
</div>

<div class="container">
    <h2>User Registration</h2>
    <?php if (!empty($success)) echo "<p style='color:green;text-align:center;'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Choose username" required>
        <input type="password" name="password" placeholder="Choose password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>
