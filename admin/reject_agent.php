<?php
include "../includes/config.php";

$id = $_GET['id'];
mysqli_query($conn, "UPDATE agent SET status='rejected' WHERE id=$id");

header("Location: agent_request.php");
exit;
