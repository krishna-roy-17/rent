<?php
require $_SERVER['DOCUMENT_ROOT']."/rent/includes/session_boot.php";
include "../includes/config.php";

/* Block browser cache (forces blank page on Back) */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/* Role protection */
if (!isset($_SESSION['adminLogin'])) {
    header("Location: /rent/index.php");
    exit();
}
$inactive = 6000; // 15 minutes
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $inactive)) {
    session_unset();
    session_destroy();
    header("Location: /rent/includes/agent_login.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();





if (
    isset($_SESSION['userLogin']) ||
    isset($_SESSION['agentLogin']) ||
    isset($_SESSION['adminLogin'])
) {
?>
<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>
<?php } ?>
<?php
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(id) AS total_users FROM users"))['total_users'] ?? 0;

// Total Agents
$totalAgents = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(id) AS total_agents FROM agent where status='approved'"))['total_agents'] ?? 0;

// Total Equipment
$totalEquipment = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(id) AS total_equipment FROM equipments"))['total_equipment'] ?? 0;

// Total Bookings & Revenue
$bookingSummary = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(b_id) AS total_bookings,
          IFNULL(SUM(CASE WHEN status='completed' THEN total_cost ELSE 0 END), 0) AS total_revenue,
           SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) AS active_bookings,
           SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed_bookings,
           SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) AS cancelled_bookings
    FROM bookings
")) ?? [];

/* ====== AGENT PERFORMANCE DATA ====== */
$agentPerformance = [];
$res = mysqli_query($conn,"
    SELECT a.name AS agent_name, 
    COUNT(b.b_id) AS bookings, 
            IFNULL(SUM(CASE WHEN b.status='completed' THEN b.total_cost ELSE 0 END), 0) AS revenue
    FROM agent a
    LEFT JOIN equipments e ON e.agent_id = a.id
    LEFT JOIN bookings b ON b.e_id = e.id
    GROUP BY a.id
");
while($row=mysqli_fetch_assoc($res)) $agentPerformance[] = $row;

/* ====== CATEGORY EQUIPMENT DATA ====== */
$categoryData = [];
$res = mysqli_query($conn,"
    SELECT c.name AS category, COUNT(e.id) AS total_equipment
    FROM categories c
    LEFT JOIN equipments e ON e.category_name = c.name
    GROUP BY c.id
");
while($row=mysqli_fetch_assoc($res)) $categoryData[] = $row;

/* ====== BOOKING OVER TIME ====== */
$bookingOverTime = [];
$res = mysqli_query($conn,"
    SELECT DATE_FORMAT(booking_from,'%b') AS month,
           COUNT(*) AS total_bookings
    FROM bookings
    GROUP BY MONTH(booking_from)
    ORDER BY MONTH(booking_from)
");
while($row=mysqli_fetch_assoc($res)) $bookingOverTime[] = $row;


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin_dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
</head>
<body>
    <div class="dashboard_sidebar">
        <h2><a href="admin_dashboard.php">Admin Dashboard</a></h2>
        <ul>
            <li><a href="/rent/admin/agent_request.php">Agent Request</a></li>
            <li><a href="booking_history.php">Booking History</a></li>
            <li><a href="revenue_report.php">Revenue Report</a></li>
            <li><a href="user_feedback.php">User Feedback</a></li>
            <li><a href="/rent/includes/logout.php">Logout</a></li>            
        </ul>
    </div>
    <div class="dashboard_main">
    <h2>Welcome Admin!</h2>

    <!-- STAT CARDS -->
    <div class="admin-dashboard-stats" style="margin-top:10px;">
        <div class="stat-card blue"><h3><?= $totalUsers ?></h3><p>Total Users</p></div>
        <div class="stat-card purple"><h3><?= $totalAgents ?></h3><p>Total Agents</p></div>
        <div class="stat-card orange"><h3><?= $totalEquipment ?></h3><p>Total Equipment</p></div>
        <div class="stat-card red"><h3><?= $bookingSummary['total_bookings'] ?></h3><p>Total Bookings</p></div>
        <div class="stat-card green"><h3>Rs. <?= number_format($bookingSummary['total_revenue'],2) ?></h3><p>Total Revenue</p></div>
    </div>

    <!-- CHARTS -->
    <div class="admin-chart-row">

        <!-- Agent Performance -->
        <div class="achart-box" style="width:100%;">
            <h3>Agent Performance</h3>
            <canvas id="agentPerformanceChart" style="height:125px;"></canvas>
        </div>

        <!-- Category Pie Chart -->
        <div class="achart-box"style="width:100%;">
            <h3>Equipment by Category</h3>
            <canvas id="categoryChart" style="height:125px; width:100px"></canvas>
        </div>

        <!-- Booking Over Time -->
        <div class="achart-box" style="width:100%;">
            <h3>Booking Over Time</h3>
            <canvas id="bookingOverTimeChart" style="height:125px;"></canvas>
        </div>

        <!-- Booking Status Doughnut -->
        <div class="achart-box"style="width:100%;">
            <h3>Booking Status</h3>
            <canvas id="bookingStatusChart" style="height:125px; padding-left:0px;"></canvas>
        </div>
    </div>
</div>

<!-- JS CHARTS -->
<script>
/* === Agent Performance Bar Chart === */
const agentLabels = <?= json_encode(array_column($agentPerformance,'agent_name')) ?>;
const agentRevenue = <?= json_encode(array_column($agentPerformance,'revenue')) ?>;
new Chart(document.getElementById('agentPerformanceChart'), {
    type:'bar',
    data:{
        labels: agentLabels,
        datasets:[{label:'Revenue', data: agentRevenue, backgroundColor:'#4CAF50'}]
    },
    options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}}
});

/* === Category Pie Chart === */
const categoryLabels = <?= json_encode(array_column($categoryData,'category')) ?>;
const categoryCounts = <?= json_encode(array_column($categoryData,'total_equipment')) ?>;

// Assign enough colors for all categories
const categoryColors = [
    '#4CAF50','#2196F3','#FF9800','#E91E63','#9C27B0',
    '#000080','#FFD1DF','#00BCD4','#8BC34A','#FF5722','#795548'
].slice(0, categoryLabels.length);

new Chart(document.getElementById('categoryChart'), {
    type:'pie',
    data:{
        labels: categoryLabels,
        datasets:[{
            data: categoryCounts,
            backgroundColor: categoryColors,
            borderColor: '#fff',
            borderWidth: 1
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{ 
                position:'right',
                labels:{boxWidth:14, padding:10} // smaller color box in legend
            },
            datalabels:{
                color:'#fff',
                font:{weight:'bold', size:12},
                formatter:(value,ctx)=>{
                    const sum = ctx.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
                    return sum ? value : '';
                }
            },
            tooltip:{
                callbacks:{
                    label:(ctx)=>{
                        const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                        const value = ctx.raw;
                        const percent = total ? ((value/total)*100).toFixed(1) : 0;
                        return `${ctx.label}: ${value} (${percent}%)`;
                    }
                }
            }
        }
    },
    plugins:[ChartDataLabels]
});

/* === Booking Over Time Area Chart === */
const months = <?= json_encode(array_column($bookingOverTime,'month')) ?>;
const bookingsCount = <?= json_encode(array_column($bookingOverTime,'total_bookings')) ?>;
new Chart(document.getElementById('bookingOverTimeChart'), {
    type:'line',
    data:{
        labels: months,
        datasets:[{
            label:'Bookings',
            data: bookingsCount,
            fill:true,
            backgroundColor:'rgba(76, 175, 80, 0.2)',
            borderColor:'#4CAF50',
            tension:0.3
        }]
    },
    options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true}}}
});

/* === Booking Status Doughnut === */
const active = <?= (int)($bookingSummary['active_bookings'] ?? 0) ?>;
const completed = <?= (int)($bookingSummary['completed_bookings'] ?? 0) ?>;
const cancelled = <?= (int)($bookingSummary['cancelled_bookings'] ?? 0) ?>;
new Chart(document.getElementById('bookingStatusChart'),{
    type:'doughnut',
    data:{
        labels:['Active','Completed','Cancelled'],
        datasets:[{data:[active, completed, cancelled], backgroundColor:['#4CAF50','#2196F3','#E53935'] }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'65%',
        plugins:{
            legend:{position:'right'},
            datalabels:{
                color:'#fff',
                font:{weight:'bold', size:12},
                formatter:(value,ctx)=>{
                    const sum = ctx.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
                    return sum ? ((value/sum)*100).toFixed(1)+'%' : '';
                }
            },
            tooltip:{callbacks:{label:(ctx)=>{
                const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                const value = ctx.raw;
                const percent = total ? ((value/total)*100).toFixed(1) : 0;
                return `${ctx.label}: ${value} (${percent}%)`;
            }}}
        }
    },
    plugins:[ChartDataLabels]
});
</script>

</body>
</html>