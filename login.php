<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sid = $_POST['student_id'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute([$sid]);
    $user = $stmt->fetch();

    // password_verify checks the plain text against the stored hash
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_name'] = $user['full_name'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid Credentials</p>";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>
