<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Read cookie 
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        /* CSS based on theme */
        body.dark { background-color: #222; color: #fff; }
        body.light { background-color: #f9f9f9; color: #333; }
        .nav-bar { padding: 10px; background: #eee; color: #000; margin-bottom: 20px;}
    </style>
</head>
<body class="<?php echo $theme; ?>">

    <div class="nav-bar">
        <a href="dashboard.php">Dashboard</a> | 
        <a href="preference.php">Settings</a> | 
        <a href="logout.php">Logout</a>
    </div>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>You are currently using <b><?php echo $theme; ?> mode</b>.</p>

</body>
</html>