<?php
include "../includes/config.php";

$b_id = (int)$_GET['id'];
$status = $_GET['status'];

if (in_array($status, ['confirmed', 'cancelled'])) {
    mysqli_query($conn, "
        UPDATE bookings 
        SET status = '$status'
        WHERE b_id = $b_id
    ");
}

header("Location: new_booking.php");
exit;
