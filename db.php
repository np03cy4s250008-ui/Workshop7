<?php
// $conn = new mysqli(
//     "localhost",
//     "NP03CY4S250008",
//     "ekKQBj5yxa",
//     "NP03CY4S250008"
// );
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "student_portal"
);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
