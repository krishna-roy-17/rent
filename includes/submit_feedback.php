<?php
include "../includes/config.php";
session_start();

if (!isset($_SESSION['userLogin'])) {
    header("Location: /rent/includes/login.php");
    exit();
}

$u_id    = $_SESSION['user_id'];
$b_id    = intval($_POST['b_id']);
$rating  = intval($_POST['rating']);
$message = trim($_POST['comment']);

/* Get agent from booking */
$sql = "
SELECT e.agent_id 
FROM bookings b 
JOIN equipments e ON b.e_id = e.id 
WHERE b.b_id = ? AND b.u_id = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"ii",$b_id,$u_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($res)==0){
    die("Invalid booking");
}

$agent_id = mysqli_fetch_assoc($res)['agent_id'];
$chk = mysqli_prepare($conn,
    "SELECT f_id FROM feedback WHERE b_id=? AND u_id=?"
);
mysqli_stmt_bind_param($chk,"ii",$b_id,$u_id);
mysqli_stmt_execute($chk);
$chkRes = mysqli_stmt_get_result($chk);

if(mysqli_num_rows($chkRes) > 0){
    die("You already submitted feedback for this booking");
}
/* Insert feedback */
$sql = "
INSERT INTO feedback (u_id, b_id, agent_id, message, rating, seen)
VALUES (?, ?, ?, ?, ?, 0)
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"iiisi",$u_id,$b_id,$agent_id,$message,$rating);
mysqli_stmt_execute($stmt);

header("Location: /rent/index.php?feedback=success");
exit;
