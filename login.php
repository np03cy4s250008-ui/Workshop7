<?php
session_start();
include "db.php";
$error = "";

if (isset($_POST['login'])) {
    $stmt = $conn->prepare(
        "SELECT name, password FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $_POST['student_id']);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($_POST['password'], $row['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid login details.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "nav.php"; ?>

<div class="container">
    <h2>Login</h2>

    <?php if ($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post">
        <label>Student ID</label>
        <input name="student_id" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
