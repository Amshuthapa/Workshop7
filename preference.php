<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_theme = $_POST['theme_choice'];
    // setcookie(name, value, expire_time, path)
    setcookie('theme', $selected_theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php");
    exit();
}
?>

<h2>User Settings</h2>
<form method="POST">
    <label>Choose a Theme:</label>
    <select name="theme_choice">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <button type="submit">Save Preference</button>
</form>
<br>
<a href="dashboard.php">Back to Dashboard</a>
