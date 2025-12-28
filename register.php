<?php
include "db.php";
$success = $error = "";

if (isset($_POST['register'])) {
    $hashed = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $_POST['student_id'], $_POST['name'], $hashed);

    if ($stmt->execute()) {
        $success = "Registered successfully! Redirecting to login...";
        header("refresh:2;url=login.php");
    } else {
        $error = "Student ID already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "nav.php"; ?>

<div class="container">
    <h2>Register</h2>

    <?php if ($success) echo "<div class='success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post">
        <label>Student ID</label>
        <input name="student_id" required>

        <label>Name</label>
        <input name="name" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button name="register">Register</button>
    </form>
</div>

</body>
</html>
