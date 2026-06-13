<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "academic_clearance"
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>