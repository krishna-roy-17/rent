<?php
session_start();
include "../includes/config.php";

/* Agent login check */
if (!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true) {
    header("Location: /rent/agent/agent_login.php");
    exit();
}

$agent_id = $_SESSION['agent_id'];
$sql = "
SELECT 
    b.b_id,
    b.quantity,
    b.booking_from,
    b.booking_to,
    b.status,
    b.booking_date,
    b.total_cost,
    u.name AS user_name,
    e.name AS equipment_name
FROM bookings AS b
INNER JOIN users AS u ON b.u_id = u.id
INNER JOIN equipments AS e ON b.e_id = e.id
WHERE e.agent_id = $agent_id
AND b.status IN ('confirmed','active')
ORDER BY b.booking_date DESC LIMIT 5
";


$result = mysqli_query($conn, $sql);
$today = date('Y-m-d');

//nearby data
$today = date('Y-m-d');
$next7days = date('Y-m-d', strtotime('+7 days'));

$sql_nearby_data = "
SELECT 
    e.name AS equipment_name,
    b.booking_to
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
AND b.status IN ('confirmed','active')
AND b.booking_to BETWEEN ? AND ?
ORDER BY b.booking_to ASC
";
$stmt = mysqli_prepare($conn, $sql_nearby_data);
mysqli_stmt_bind_param($stmt, "iss", $agent_id, $today, $next7days);
mysqli_stmt_execute($stmt);
$res_nearby = mysqli_stmt_get_result($stmt);
// $nearby = mysqli_fetch_assoc($res)['nearby_returns'];

//booking by equipment
$sql_by_equipment = "
SELECT 
    e.name AS equipment_name,
    COUNT(b.b_id) AS total_bookings
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
AND b.status IN ('confirmed','active')
GROUP BY e.id
ORDER BY total_bookings DESC
";
$stmt = mysqli_prepare($conn, $sql_by_equipment);
mysqli_stmt_bind_param($stmt, "i", $agent_id);
mysqli_stmt_execute($stmt);
$res_by_equipment = mysqli_stmt_get_result($stmt);


/* 1. Total confirmed & completed bookings */
$sql_total = "
SELECT COUNT(*) AS total_bookings
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
AND b.status IN ('confirmed', 'completed','active')
";
$stmt = mysqli_prepare($conn, $sql_total);
mysqli_stmt_bind_param($stmt, "i", $agent_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$total = mysqli_fetch_assoc($res)['total_bookings'];

/* 2. Current ongoing bookings (today between booking_from and booking_to, status confirmed) */
$sql_current = "
SELECT COUNT(*) AS current_bookings
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
AND b.status IN ('confirmed','active')
AND ? BETWEEN b.booking_from AND b.booking_to
";
$stmt = mysqli_prepare($conn, $sql_current);
mysqli_stmt_bind_param($stmt, "is", $agent_id, $today);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$current = mysqli_fetch_assoc($res)['current_bookings'];

/* 3. Bookings near return (return date within next 3 days) */
$today = date('Y-m-d');
$next7days = date('Y-m-d', strtotime('+7 days')); // define the 7-day window

$sql_nearby = "
SELECT COUNT(*) AS nearby_returns
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
AND b.status IN ('confirmed','active')
AND b.booking_to BETWEEN ? AND ?
";
$stmt = mysqli_prepare($conn, $sql_nearby);
mysqli_stmt_bind_param($stmt, "iss", $agent_id, $today, $next7days); // ✅ use $next7days
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$nearby = mysqli_fetch_assoc($res)['nearby_returns'];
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
<div class="dashboard_main">
        <h1>Booking History</h1>
        <div class="dashboard-stats">
            <div class="stat-card">
                <h2><?php echo $total; ?></h2>
                <p>Total No. of Bookings</p>
            </div>
            <div class="stat-card">
                <h2><?php echo $current; ?></h2>
                <p>Current Ongoing Bookings</p>
            </div>
            <div class="stat-card">
                <h2><?php echo $nearby; ?></h2>
                <p>Bookings Near Return (Next 7 Days)</p>
            </div>
        </div>
    </div>
    <div class="current_and_nearby" style="display: flex; gap: 2px;">
    
    <!-- Current Booking Table -->
    <div class="current_booking" style="flex:1;">
      <h2 style="margin-bottom: 15px;">Current Booking</h2>
        <div class="table_box" style="height: 250px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th>Sr No</th>
                        <th>Equipment</th>
                        <th>Booking Date</th>
                        <th>Return</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $booking_date = date('Y-m-d', strtotime($row['booking_date']));
                    $return_date  = date('Y-m-d', strtotime($row['booking_to']));
                    $total_cost   = $row['total_cost'];
                    echo <<<ROW
                    <tr>
                        <td>$i</td>
                        <td>{$row['equipment_name']}</td>
                        <td>$booking_date</td>
                        <td>$return_date</td>
                        <td>$total_cost</td>
                    </tr>
                    ROW;
                    $i++;
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Nearby Returns Table -->
    <div class="nearby_returns" style="flex:1;">
        <h2>Near By Returns (with in 7 Days)</h2>
        <div class="table_box" style="height: 250px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th>Sr No</th>
                        <th>Equipment</th>
                        <th>Days Remaining</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $j=1;
                while ($row = mysqli_fetch_assoc($res_nearby)) {
    $booking_to = strtotime($row['booking_to']);
    $days_remaining = ceil(($booking_to - strtotime($today)) / 86400); 
    echo <<<ROW
    <tr>
        <td>$j</td>
        <td>{$row['equipment_name']}</td>
        <td>$days_remaining</td>
    </tr>
    ROW;
    $j++;
}
                ?>
                </tbody>
            </table>
        </div>
    </div>
     <div class="booking_by_equipment" style="flex:1;">
        <h2>Bookings by Equipment</h2>
        <div class="table_box" style="height: 250px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th>Sr No</th>
                        <th>Equipment</th>
                        <th>No. of Bookings</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k=1;
                    while ($row = mysqli_fetch_assoc($res_by_equipment)) {
                        echo <<<ROW
                        <tr>
                            <td>$k</td>
                            <td>{$row['equipment_name']}</td>
                            <td>{$row['total_bookings']}</td>
                        </tr>
                        ROW;
                        $k++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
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