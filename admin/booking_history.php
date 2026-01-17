<?php
session_start();
include "../includes/config.php";

/* Admin login check */
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header("Location: /rent/admin/admin_login.php");
    exit();
}

/* Filters & Search */
$search = $_GET['search'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$user_id = intval($_GET['user_id'] ?? 0);
$agent_id = intval($_GET['agent_id'] ?? 0);
$equipment_id = intval($_GET['equipment_id'] ?? 0);
$status_filter = $_GET['status'] ?? '';
// $payment_status = $_GET['payment_status'] ?? '';

/* Pagination */
$limit = 7;
$page = intval($_GET['page'] ?? 1);
$offset = ($page - 1) * $limit;

/* Booking Query */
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
    a.name AS agent_name,
    e.name AS equipment_name
FROM bookings b
JOIN users u ON b.u_id = u.id
JOIN equipments e ON b.e_id = e.id
LEFT JOIN agent a ON e.agent_id = a.id
WHERE 1=1
";


/* Dynamic filters */
if($search) $sql .= " AND (b.b_id LIKE '%$search%' OR u.name LIKE '%$search%' OR a.name LIKE '%$search%')";
if($from_date) $sql .= " AND b.booking_from >= '$from_date'";
if($to_date) $sql .= " AND b.booking_to <= '$to_date'";
if($user_id) $sql .= " AND u.id = $user_id";
if($agent_id) $sql .= " AND a.id = $agent_id";
if($equipment_id) $sql .= " AND e.id = $equipment_id";
if($status_filter) $sql .= " AND b.status = '$status_filter'";

$sql .= " ORDER BY b.booking_date DESC LIMIT $offset, $limit";

$result = mysqli_query($conn, $sql);

/* Summary Cards */
$sql_summary = "
SELECT 
    COUNT(*) AS total_bookings,  -- all bookings
    SUM(CASE WHEN status='confirmed' THEN 1 ELSE 0 END 
        + CASE WHEN status='active' THEN 1 ELSE 0 END) AS active_bookings,  -- confirmed + active
    SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed_bookings,
    SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) AS cancelled_bookings,
    IFNULL(SUM(CASE WHEN status='completed' THEN total_cost ELSE 0 END), 0) AS total_revenue
FROM bookings
WHERE status IN ('pending','confirmed','active','completed','cancelled')";

$res_summary = mysqli_query($conn, $sql_summary);
$summary = mysqli_fetch_assoc($res_summary);

$sql_count = "
SELECT COUNT(*) AS total
FROM bookings b
JOIN users u ON b.u_id = u.id
JOIN equipments e ON b.e_id = e.id
LEFT JOIN agent a ON e.agent_id = a.id
WHERE 1=1
";

if($search) $sql_count .= " AND (b.b_id LIKE '%$search%' OR u.name LIKE '%$search%' OR a.name LIKE '%$search%')";
if($from_date) $sql_count .= " AND b.booking_from >= '$from_date'";
if($to_date) $sql_count .= " AND b.booking_to <= '$to_date'";
if($user_id) $sql_count .= " AND u.id = $user_id";
if($agent_id) $sql_count .= " AND ag.id = $agent_id";
if($equipment_id) $sql_count .= " AND e.id = $equipment_id";
if($status_filter) $sql_count .= " AND b.status = '$status_filter'";

$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_rows = $row_count['total'];
$total_pages = ceil($total_rows / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking History</title>
<link rel="stylesheet" href="../css/dashboard.css"/>
<style>
/* Status color coding */
.status-pending {background: #facc15; color: #000; padding: 3px 8px; border-radius: 5px;}
.status-approved {background: #3b82f6; color: #fff; padding: 3px 8px; border-radius: 5px;}
.status-ongoing {background: #8b5cf6; color: #fff; padding: 3px 8px; border-radius: 5px;}
.status-completed {background: #16a34a; color: #fff; padding: 3px 8px; border-radius: 5px;}
.status-cancelled {background: #dc2626; color: #fff; padding: 3px 8px; border-radius: 5px;}
</style>
</head>
<body>
<div class="dashboard_sidebar">
    <h2><a href="admin_dashboard.php">Admin Dashboard</a></h2>
    <ul>
        <li><a href="/rent/admin/agent_request.php">Agent Request</a></li>
        <li><a href="booking_history.php" class="active">Booking History</a></li>
        <li><a href="revenue_report.php">Revenue Report</a></li>
        <li><a href="user_feedback.php">User Feedback</a></li>
        <li><a href="/rent/includes/logout.php">Logout</a></li>            
    </ul>
</div>

<div class="dashboard_main">
    <h1>Booking History</h1>

    <!-- Summary Cards -->
  <div class="admin-dashboard-stats">

    <div class="stat-card">
        <h2><?= $summary['total_bookings']; ?></h2>
        <p>Total No. of Bookings</p>
    </div>

    <div class="stat-card">
        <h2><?= $summary['active_bookings']; ?></h2>
        <p>Current Ongoing Bookings</p>
    </div>

    <div class="stat-card">
        <h2><?= $summary['completed_bookings']; ?></h2>
        <p>Completed Bookings</p>
    </div>

    <div class="stat-card">
        <h2><?= $summary['cancelled_bookings']; ?></h2>
        <p>Cancelled Bookings</p>
    </div>

    <div class="stat-card">
        <h2>Rs. <?= number_format($summary['total_revenue'], 2); ?></h2>
        <p>Total Revenue</p>
    </div>

</div>


   <div class="filter_div"> <!-- Filter/Search Section -->
    <form method="get" class="filter_form">
        <div class="filter"><input type="text" name="search" placeholder="Booking ID / User / Agent" value="<?= htmlspecialchars($search) ?>"></div>
        <div class="filter"><input type="date" name="from_date" value="<?= $from_date ?>"></div>
        <div class="filter"><input type="date" name="to_date" value="<?= $to_date ?>"></div>
        <div class="filter"><select name="status">
            <option value="">All Status</option>
            <option value="pending" <?= $status_filter=='pending'?'selected':'' ?>>Pending</option>
            <option value="approved" <?= $status_filter=='confirmed'?'selected':'' ?>>confirmed</option>
            <option value="active" <?= $status_filter=='active'?'selected':'' ?>>Active</option>
            <option value="completed" <?= $status_filter=='completed'?'selected':'' ?>>Completed</option>
            <option value="cancelled" <?= $status_filter=='cancelled'?'selected':'' ?>>Cancelled</option>
        </select></div>
        <button type="submit">Filter</button>
        <a href="booking_history.php">Reset</a>
    </form>
</div>
    <!-- Booking Table -->
    <table border="1" cellpadding="2.5" cellspacing="0" style='text-align:center;'>
        <thead>
            <tr>
                <th scope="col" width="5%">Booking ID</th>
                <th scope="col" width="10%">User</th>
                <th scope="col" width="10%">Agent</th>
                <th scope="col" width="20%">Equipment</th>
                <th scope="col" width="10%">Start Date</th>
                <th scope="col" width="10%">End Date</th>
                <th scope="col" width="15%">Total Revenue</th>
                <!-- <th>Payment</th> -->
                <th scope="col" width="15%">Status</th>
                <!-- <th>Actions</th> -->
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['b_id'] ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td><?= htmlspecialchars($row['agent_name']) ?></td>
                <td><?= htmlspecialchars($row['equipment_name']) ?></td>
                <td><?= $row['booking_from'] ?></td>
                <td><?= $row['booking_to'] ?></td>
                <td>Rs. <?= number_format($row['total_cost'],2) ?></td>
                
                <td class="status-<?= strtolower($row['status']) ?>"><?= ucfirst($row['status']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination Placeholder -->
   <div class="pagination">
        <!-- Previous -->
        <?php if($page > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">⬅ Previous</a>
        <?php else: ?>
            <a class="disabled">⬅ Previous</a>
        <?php endif; ?>

        <!-- Page info -->
        <span>Page <?= $page ?> of <?= $total_pages ?></span>

        <!-- Next -->
        <?php if($page < $total_pages): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">Next ➡</a>
        <?php else: ?>
            <a class="disabled">Next ➡</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
