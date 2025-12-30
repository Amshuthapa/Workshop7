<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sid = $_POST['student_id'];
    $name = $_POST['name'];
    // password_hash creates a secure BCRYPT string
    $hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        $sql = "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sid, $name, $hashed_password]);

        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<h2>Register</h2>
<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID (e.g. np001)" required><br><br>
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>