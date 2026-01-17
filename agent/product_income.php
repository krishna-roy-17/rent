<?php
session_start();
include "../includes/config.php";

/* Agent login check */
if (!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true) {
    header("Location: /rent/agent/agent_login.php");
    exit();
}

$agent_id = $_SESSION['agent_id'];

/* Filters */
$equipment_id = intval($_GET['equipment_id'] ?? 0);
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

$where = "WHERE e.agent_id = $agent_id AND b.status IN ('active','completed')";

if ($equipment_id) $where .= " AND e.id = $equipment_id";
if ($from_date) $where .= " AND b.booking_from >= '$from_date'";
if ($to_date) $where .= " AND b.booking_to <= '$to_date'";
$limit = 4; // number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* Equipment-wise income */
$sql = "
SELECT 
    e.id,
    e.name AS equipment_name,
    COUNT(b.b_id) AS total_bookings,
    SUM(DATEDIFF(b.booking_to, b.booking_from) + 1) AS total_days,
   IFNULL(SUM(CASE WHEN b.status='completed' THEN b.total_cost ELSE 0 END), 0) AS total_income
FROM bookings b
JOIN equipments e ON b.e_id = e.id
$where
GROUP BY e.id
ORDER BY total_income DESC
LIMIT $limit OFFSET $offset
";

$result = mysqli_query($conn, $sql);

/* Summary */
$summary_sql = "
SELECT 
   IFNULL(SUM(CASE WHEN b.status='completed' THEN b.total_cost ELSE 0 END), 0) AS total_revenue,
    COUNT(b.b_id) AS total_bookings
FROM bookings b
JOIN equipments e ON b.e_id = e.id
$where
";

$summary = mysqli_fetch_assoc(mysqli_query($conn, $summary_sql));

/* Data for charts */
$equipments = [];
$income = [];
$top_equipment = 'N/A';
$table_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $equipments[] = $row['equipment_name'];
    $income[] = $row['total_income'];
    if ($top_equipment === 'N/A') {
        $top_equipment = $row['equipment_name'];
    }
    $table_data[] = $row;
}

/* Equipment dropdown */
$equip_list = mysqli_query($conn, "SELECT id, name FROM equipments WHERE agent_id = $agent_id");
$count_sql = "
SELECT COUNT(*) AS total
FROM (
    SELECT e.id
    FROM bookings b
    JOIN equipments e ON b.e_id = e.id
    $where
    GROUP BY e.id
) AS temp
";

$count_result = mysqli_query($conn, $count_sql);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $limit);

?>
<!DOCTYPE html>
<html>
<head>
<title>Equipment Income Analytics</title>
<link rel="stylesheet" href="../css/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>


<style>
.stat-card{background:#fff;padding:18px;border-radius:10px}

.pieChart{margin:0px}
.filter-row{display:flex;gap:10px;margin-bottom:20px}
.income-table{width:100%;background:#fff;border-collapse:collapse}
.income-table th,.income-table td{padding:12px;border-bottom:1px solid #ddd}
</style>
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

<div class="dashboard_main" style='padding:20px;'>
<h1>Equipment Income Analytics</h1>
<!-- <p>Monitor income performance of rented equipment</p> -->
<div class="dashboard_product">

  <div class="chart-box">
    <h3>Income Contribution</h3>
    <canvas id="pieChart"></canvas>
  </div>
  <div class="chart-box">
    <h3>Equipment vs Income</h3>
    <canvas id="barChart"></canvas>
  </div>

<!-- 🔢 STAT CARDS -->
<div class="stat-row" >
  <div class="estat-card" style='background: linear-gradient(135deg, #4CAF50, #45a049);'>
    <h2>Rs. <?= number_format($summary['total_revenue'], 2) ?></h2>
    <p>Total Revenue</p>
</div>

    
<div class="estat-card" style='background: linear-gradient(135deg, #4CAF50, #45a049);'>
    <h2><?= $summary['total_bookings'] ?></h2>
    <p>Total Bookings</p>
</div>

<div class="estat-card" style='background: linear-gradient(135deg, #4CAF50, #45a049);'>
    <h2><?= $top_equipment ?></h2>
    <p>Top Equipment</p>
</div>
</div>


</div>
<!-- 🔍 FILTERS -->
 <div class="filter_div">
<form class="filter_form" method="get">
  <div class="filter"><select name="equipment_id">
    <option value="">All Equipment</option>
    <?php while($e = mysqli_fetch_assoc($equip_list)): ?>
      <option value="<?= $e['id'] ?>" <?= $equipment_id==$e['id']?'selected':'' ?>>
        <?= htmlspecialchars($e['name']) ?>
      </option>
    <?php endwhile; ?>
  </select>
    </div>
  <div class="filter"><input type="date" name="from_date" value="<?= $from_date ?>"></div>
  <div class="filter"><input type="date" name="to_date" value="<?= $to_date ?>"></div>
 <button type="submit">Filter</button>
        <a href="product_incone.php">Reset</a>
</form>
    </div>
<!-- 📋 TABLE -->
<table border="1" cellpadding="5" cellspacing="0" style="text-align:center; width:100%; border-collapse: collapse; height:100px;">
    <thead>
        <tr>
            <th scope="col" style="width:30%; padding:5px;">Equipment</th>
            <th scope="col" style="width:20%; padding:5px;">Bookings</th>
            <th scope="col" style="width:20%; padding:5px;">Days Rented</th>
            <th scope="col" style="width:30%; padding:5px;">Total Income (Rs.)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($table_data as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['equipment_name']) ?></td>
            <td><?= $row['total_bookings'] ?></td>
            <td><?= $row['total_days'] ?></td>
            <td>Rs. <?= number_format($row['total_income'],2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="pagination">
    <!-- Previous -->
    <?php if($page > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">⬅ Previous</a>
    <?php else: ?>
        <span class="disabled">⬅ Previous</span>
    <?php endif; ?>

    <!-- Page info -->
    <span>Page <?= $page ?> of <?= $total_pages ?></span>

    <!-- Next -->
    <?php if($page < $total_pages): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">Next ➡</a>
    <?php else: ?>
        <span class="disabled">Next ➡</span>
    <?php endif; ?>
</div>

</div>

<script>
const labels = <?= json_encode($equipments) ?>;
const data = <?= json_encode(array_map('floatval', $income)) ?>;

const pieChartCanvas = document.getElementById('pieChart').getContext('2d');
new Chart(pieChartCanvas, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: [
                '#4CAF50', '#FF9800', '#2196F3', '#E91E63', '#9C27B0',
                '#FFC107', '#00BCD4', '#8BC34A', '#FF5722', '#795548'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'right',
                labels: { boxWidth: 14, padding: 15 }
            },
            datalabels: {
                color: '#fff',
                font: { weight: 'bold', size: 12 },
                formatter: (value, ctx) => {
                    const dataset = ctx.chart.data.datasets[0].data;
                    const sum = dataset.reduce((a, b) => a + b, 0);
                    const percent = ((value / sum) * 100).toFixed(1);
                    return percent + '%';
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a,b)=>a+b,0);
                        const value = context.raw;
                        const percent = ((value / total) * 100).toFixed(1);
                        return `${context.label}: Rs. ${value} (${percent}%)`;
                    }
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});

const barChartCanvas = document.getElementById('barChart').getContext('2d');
new Chart(barChartCanvas, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Income (Rs.)',
            data: data,
            backgroundColor: '#4CAF50'
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});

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
