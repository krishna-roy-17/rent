<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "krishirent";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* 1️⃣ Move CONFIRMED → ACTIVE */
mysqli_query($conn, "
UPDATE bookings
SET status = 'active'
WHERE status = 'confirmed'
AND CURDATE() BETWEEN booking_from AND booking_to
");

/* 2️⃣ Move ACTIVE → COMPLETED */
mysqli_query($conn, "
UPDATE bookings
SET status = 'completed'
WHERE status = 'active'
AND booking_to < CURDATE()
");
?>
