<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">
    <div class="brand">Student Portal</div>

    <div class="nav-links">
        <?php if (!isset($_SESSION['logged_in'])) { ?>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php } else { ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="preference.php">Theme</a>
            <form action="logout.php" method="post" style="display:inline;">
                <button type="submit">Logout</button>
            </form>
        <?php } ?>
    </div>
</div>
