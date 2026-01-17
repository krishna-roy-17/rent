<?php
session_start();
include "../includes/config.php";

/* Agent login check */
if (!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true) {
    header("Location: /rent/agent/agent_login.php");
    exit();
}

$agent_id = $_SESSION['agent_id']; // Make sure this is set when agent logs in

/* Fetch bookings for current agent */
$sql = "
SELECT 
    b.b_id,
    b.quantity,
    b.booking_from,
    b.booking_to,
    b.location,
    b.status,
    b.booking_date,
    u.name AS user_name,
    e.name AS equipment_name
FROM bookings b
JOIN users u ON b.u_id = u.id
JOIN equipments e ON b.e_id = e.id
WHERE 
    e.agent_id = $agent_id
    AND b.status IN ('pending')
ORDER BY b.booking_date DESC
";

$result = mysqli_query($conn, $sql);

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view booking</title>
    <link rel="stylesheet" href="../css/dashboard.css"/>
</head>
<body>
    <div class="dashboard_sidebar">
    <h2><a href="agent_dashboard.php">Agent Dashboard</a></h2>
    <ul>

        <li class="dropdown">
            <span onclick="toggleMenu(this)">Equipment ▾</span>
            <ul class="submenu">
                <li><a href="addproduct.php">Add Equipment</a></li>
                <li><a href="displayproduct.php">View Equipment</a></li>
            </ul>
        </li>

        <li class="dropdown">
            <span onclick="toggleMenu(this)">Booking ▾</span>
            <ul class="submenu">
                <li><a href="new_booking.php">New Booking</a></li>
                <li><a href="view_booking.php">Current Booking</a></li>
                <li><a href="booking_history.php">Booking History</a></li>
            </ul>
        </li>

        <li><a href="product_income.php">Product Wise Income</a></li>
        <li><a href="agent_review.php">Review Feedback</a></li>
        <li><a href="/rent/includes/logout.php">Logout</a></li>

    </ul>
</div>
    <div class="user_feedback">
        <h2>New Booking</h2>
        <div class="table_box" style="height: 450px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th scope="col">sr_no</th>
                        <th scope="col">User</th>
                        <th scope="col">Equipment</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Booking From</th>
                        <th scope="col">Booking To</th>
                        <th scope="col">Location</th>
                        <th scope="col">status</th>

                        <th scope="col">Action</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php
                        // $q = "SELECT * FROM feedback ORDER BY f_id DESC";
                        // $data = mysqli_query($conn,$q);
                        $i=1;
                        while ($row = mysqli_fetch_assoc($result)) {
   echo <<<QUERY
<tr>
    <td>$i</td>
    <td>{$row['user_name']}</td>
    <td>{$row['equipment_name']}</td>
    <td>{$row['quantity']}</td>
    <td>{$row['booking_from']}</td>
    <td>{$row['booking_to']}</td>
    <td>{$row['location']}</td>

QUERY;

// Dynamic status color
$statusColor = match($row['status']) {
    'pending' => 'orange',
    'confirmed' => 'green',
    'cancelled' => 'red',
    default => 'black'
};

echo "<td style='color: $statusColor; font-weight: bold;'>{$row['status']}</td>";

// Continue with action buttons
echo <<<QUERY
    <td>
QUERY;

if ($row['status'] === 'pending') {
    echo <<<ACTION
        <a class="btn" href="update_booking_status.php?id={$row['b_id']}&status=confirmed">✅ Confirm</a>
        <a class="del_btn" href="update_booking_status.php?id={$row['b_id']}&status=cancelled">❌ Cancel</a>
ACTION;
} else {
    echo "---";
}

echo "</td></tr>";

    $i++;
}
                                ?>
                                
                            </tbody>
                        </table>



        </div>


    </div>
    <script>
function toggleMenu(el) {
    let submenu = el.nextElementSibling;

    // close other menus
    document.querySelectorAll(".submenu").forEach(menu => {
        if (menu !== submenu) {
            menu.style.display = "none";
        }
    });

    // toggle this one
    submenu.style.display = submenu.style.display === "block" ? "none" : "block";
}
</script>
</body>
</html>