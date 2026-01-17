<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: /rent/includes/login.php");
    exit();
}

// Check all required fields
if(empty($_POST['equipment_id']) || empty($_POST['qty']) || empty($_POST['booking_from']) || empty($_POST['booking_to']) || empty($_POST['address'])){
    die("Invalid request. Please fill all fields.");
}

$user_id = $_SESSION['user_id'];
$equipment_id = intval($_POST['equipment_id']);
$qty = intval($_POST['qty']);
$booking_from = $_POST['booking_from'];
$booking_to = $_POST['booking_to'];
$location = $_POST['address'];
$status = "pending";
// Check if qty is valid
if($qty <= 0){
    die("Invalid quantity");
}

// Get equipment info
$sql = "SELECT stock, rental_price FROM equipments WHERE id = $equipment_id";
$res = mysqli_query($conn, $sql);
$equipment = mysqli_fetch_assoc($res);

$stock = (int)$equipment['stock'];
$price_per_day = (float)$equipment['rental_price'];


// Check availability for selected dates
$sql2 = "SELECT SUM(quantity) AS total_booked 
         FROM bookings 
         WHERE e_id = $equipment_id 
         AND status='confirmed'
         AND (booking_from <= '$booking_to' AND booking_to >= '$booking_from')";
$res2 = mysqli_query($conn, $sql2);
$row2 = mysqli_fetch_assoc($res2);
$booked = (int)($row2['total_booked'] ?? 0);
$start = new DateTime($booking_from);
$end   = new DateTime($booking_to);

// difference + 1 so same-day booking = 1 day
$days = $start->diff($end)->days + 1;

if ($days <= 0) {
    die("Invalid booking dates");
}

function getFirstAvailableDate($conn, $equipment_id, $qty, $start){
    for($i=0;$i<60;$i++){
        $q = mysqli_query($conn,"
            SELECT IFNULL(SUM(quantity),0) AS booked
            FROM bookings
            WHERE e_id=$equipment_id
            AND status='confirmed'
            AND '$start' BETWEEN booking_from AND booking_to
        ");
        $b = mysqli_fetch_assoc($q);
        if(($GLOBALS['stock'] - $b['booked']) >= $qty){
            return $start;
        }
        $start = date("Y-m-d", strtotime("$start +1 day"));
    }
    return false;
}

$bestDate = getFirstAvailableDate($conn,$equipment_id,$qty,$booking_from);

if($bestDate !== $booking_from){
    die("Requested quantity not available. Available from $bestDate");
}

$total_cost = $price_per_day * $qty * $days;

// Insert booking
$sql3 = "INSERT INTO bookings (u_id, e_id, quantity, booking_from, booking_to,location,status,total_cost) 
         VALUES ($user_id, $equipment_id, $qty, '$booking_from', '$booking_to','$location','$status',$total_cost)";

if(mysqli_query($conn, $sql3)){
    // echo "Booking successful!";
    echo "<script>alert('Booking successfull');</script>";
    // header("Location: /rent/includes/booking.php"); 
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
