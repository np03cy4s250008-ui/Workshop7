<?php
session_start();
if (isset($_SESSION['logged_in'])) {
    header("Location: dashboard.php");
    exit();
}
$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo ($theme === 'dark') ? 'dark' : ''; ?>">

<?php include "nav.php"; ?>

<div class="container">
    <h2>Student Grade Portal</h2>
    <p>Please register or login to continue.</p>
</div>

</body>
</html>
