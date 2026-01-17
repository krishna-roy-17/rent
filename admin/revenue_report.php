<?php
session_start();
include "../includes/config.php";

if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header("Location: /rent/admin/admin_login.php");
    exit();
}

/* Filters */
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$agent_id = intval($_GET['agent_id'] ?? 0);

$where = "WHERE b.status IN ('confirmed','active','completed')";

if($from) $where .= " AND b.booking_from >= '$from'";
if($to)   $where .= " AND b.booking_to <= '$to'";
if($agent_id) $where .= " AND e.agent_id = $agent_id";

/* Monthly Data */
$sql = "
SELECT 
    DATE_FORMAT(b.booking_from, '%Y-%m') AS month,
    COUNT(*) AS total_bookings,
    IFNULL(SUM(CASE WHEN status='completed' THEN total_cost ELSE 0 END), 0) AS total_revenue
FROM bookings b
JOIN equipments e ON b.e_id = e.id
$where
GROUP BY month
ORDER BY month ASC
";


$res = mysqli_query($conn, $sql);

$months = [];
$bookings = [];
$revenue = [];

while($r = mysqli_fetch_assoc($res)){
    $months[] = date("M Y", strtotime($r['month']."-01"));
    $bookings[] = (int)$r['total_bookings'];
    $revenue[] = (float)$r['total_revenue'];
}

/* Summary Cards */
$summary_sql = "
SELECT 
    COUNT(*) AS total_bookings,  -- all bookings
    SUM(CASE WHEN status='confirmed' THEN 1 ELSE 0 END 
        + CASE WHEN status='active' THEN 1 ELSE 0 END) AS ongoing,  -- confirmed + active
    SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) AS cancelled,
    IFNULL(SUM(CASE WHEN status='completed' THEN total_cost ELSE 0 END), 0) AS total_revenue
FROM bookings
WHERE status IN ('pending','confirmed','active','completed','cancelled')";

$summary = mysqli_fetch_assoc(mysqli_query($conn,$summary_sql));

/* Agent Wise Income */
// $agent_sql = "
// SELECT 
//     a.id,
//     a.name,
//     COUNT(b.b_id) AS total_bookings,
//     SUM(b.total_cost) AS total_income
// FROM bookings b
// JOIN equipments e ON b.e_id = e.id
// JOIN agent a ON e.agent_id = a.id
// $where
// GROUP BY a.id
// ORDER BY total_income DESC
// ";
// $agent_result = mysqli_query($conn,$agent_sql);

/* Agent Dropdown */
$agent_list = mysqli_query($conn,"SELECT id,name FROM agent");
?>
<!DOCTYPE html>
<html>
<head>
<title>Revenue Report</title>
<link rel="stylesheet" href="../css/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.filter_form{display:flex;gap:10px;margin-bottom:10px;margin-top:0px}
.filter_form input,.filter_form select{padding:6px}
.chart-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:10px}
</style>
</head>

<body>

<div class="dashboard_sidebar">
    <h2><a href="admin_dashboard.php">Admin Dashboard</a></h2>
    <ul>
        <li><a href="/rent/admin/agent_request.php">Agent Request</a></li>
        <li><a href="booking_history.php">Booking History</a></li>
        <li><a href="revenue_report.php" class="active">Revenue Report</a></li>
        <li><a href="user_feedback.php">User Feedback</a></li>
        <li><a href="/rent/includes/logout.php">Logout</a></li>
    </ul>
</div>

<div class="dashboard_main">
<h1>📊 Booking & Revenue Report</h1>
<div class="filter_div" style='margin-top:0px;'>
<form class="filter_form" method="get">
    <div class="filter"><input type="date" name="from" value="<?= $from ?>"></div>
    <div class="filter"><input type="date" name="to" value="<?= $to ?>"></div>
    <div class="filter"><select name="agent_id">
        <option value="">All Agents</option>
        <?php while($a=mysqli_fetch_assoc($agent_list)): ?>
            <option value="<?= $a['id'] ?>" <?= $agent_id==$a['id']?'selected':'' ?>>
                <?= htmlspecialchars($a['name']) ?>
            </option>
        <?php endwhile; ?>
    </select></div>
    <button type="submit">Apply</button>
    <a href="revenue_report.php">Reset</a>
</form>
        </div>
<div class="admin-dashboard-stats">
  <div class="stat-card"><h2><?= $summary['total_bookings'] ?></h2><p>Total Bookings</p></div>
  <div class="stat-card"><h2><?= $summary['completed'] ?></h2><p>Completed</p></div>
  <div class="stat-card"><h2><?= $summary['cancelled'] ?></h2><p>Cancelled</p></div>
  <div class="stat-card"><h2><?= $summary['ongoing'] ?></h2><p>Ongoing</p></div>
  <div class="stat-card"><h2>Rs. <?= number_format($summary['total_revenue'],2) ?></h2><p>Total Revenue</p></div>
</div>

<div class="chart-row">
  <div class="chart-box">
    <h3>Bookings Per Month</h3>
    <canvas id="bookingChart"></canvas>
  </div>
  <div class="chart-box">
    <h3>Revenue Trend</h3>
    <canvas id="revenueChart"></canvas>
  </div>
</div>

</div>

<script>
const labels = <?= json_encode($months) ?>;
const bookings = <?= json_encode($bookings) ?>;
const revenue = <?= json_encode($revenue) ?>;

new Chart(document.getElementById('bookingChart'),{
  type:'bar',
  data:{ labels:labels, datasets:[{label:'Bookings', data:bookings, backgroundColor:'#4CAF50'}]},
  options:{ scales:{y:{beginAtZero:true}} }
});

new Chart(document.getElementById('revenueChart'),{
  type:'line',
  data:{ labels:labels, datasets:[{label:'Revenue (Rs.)', data:revenue, borderColor:'#FF9800', tension:0.4, fill:false}]}
});
</script>

</body>
</html>
