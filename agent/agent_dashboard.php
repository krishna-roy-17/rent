<?php
require $_SERVER['DOCUMENT_ROOT']."/rent/includes/session_boot.php";

// session_start();
include "../includes/config.php";
/* Block browser cache (forces blank page on Back) */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/* Role protection */
if (!isset($_SESSION['agentLogin'])) {
    header("Location: /rent/index.php");
    exit();
}
$agent_id = $_SESSION['agent_id'];

$stmt = $conn->prepare("
SELECT
COUNT(b.b_id) AS total_bookings,
SUM(CASE WHEN b.status='active' THEN 1 ELSE 0 END) AS active_bookings,
SUM(CASE WHEN b.status='completed' THEN 1 ELSE 0 END) AS completed_bookings,
SUM(CASE WHEN b.status='confirmed' THEN 1 ELSE 0 END) AS confirmed_bookings,

SUM(CASE WHEN b.status='cancelled' THEN 1 ELSE 0 END) AS cancelled_bookings,
IFNULL(SUM(CASE WHEN b.status='completed' THEN total_cost ELSE 0 END), 0) AS total_revenue
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = ?
");

$stmt->bind_param("i", $agent_id);
$stmt->execute();
$summary = $stmt->get_result()->fetch_assoc();


$monthlyRevenue = [];
$res = mysqli_query($conn,"
SELECT 
DATE_FORMAT(booking_from,'%b') AS month,
SUM(total_cost) AS total
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE e.agent_id = $agent_id
AND b.status='completed'
GROUP BY MONTH(booking_from)
ORDER BY MONTH(booking_from)
");

while($row=mysqli_fetch_assoc($res)){
    $monthlyRevenue[] = $row;
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>agent_dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css"/>
  
<?php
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<?php } ?>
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
       <h2>Welcome, <?= htmlspecialchars($_SESSION['agent_name']) ?>!</h2>

    <!-- Stat Cards -->
     
    <div class="agent-dashboard-stats">

        <div class="stat-card blue">
            <h3><?= $summary['total_bookings'] ?></h3>
            <p>Total Bookings</p>
        </div>

         <div class="stat-card red">
            <h3><?= $summary['completed_bookings'] ?></h3>
            <p>Completed Rentals</p>
        </div>

        <div class="stat-card orange">
            <h3><?= $summary['active_bookings'] ?></h3>
            <p>Active Rentals</p>
        </div>

       
         <div class="stat-card green">
            <h3>Rs. <?= number_format($summary['total_revenue'],2) ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="chart-row">
        <div class="chart-box">
            <h3>Monthly Revenue</h3>
            <canvas id="revenueChart" style="height:300px;"></canvas>
        </div>

        <div class="chart-box">
            <h3>Booking Status</h3>
            <canvas id="bookingChart" style="height:300px;"></canvas>
        </div>
    </div>

    </div>
   <script>
const revenueData = <?= json_encode($monthlyRevenue) ?>;

if(revenueData.length > 0){
    new Chart(document.getElementById("revenueChart"), {
        type: "line",
        data: {
            labels: revenueData.map(r => r.month),
            datasets: [{
                label: "Monthly Revenue",
                data: revenueData.map(r => r.total),
                fill: true,
                borderWidth: 2
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false
        }
    });
}else{
    document.getElementById("revenueChart").parentElement.innerHTML = 
        "<p style='text-align:center;color:#999'>No revenue data yet</p>";
}
</script>

<script>
const active = Number(<?= json_encode((int)($summary['active_bookings'] ?? 0)) ?>);
const completed = Number(<?= json_encode((int)($summary['completed_bookings'] ?? 0)) ?>);
const cancelled = Number(<?= json_encode((int)($summary['cancelled_bookings'] ?? 0)) ?>);
const confirmed = Number(<?= json_encode((int)($summary['confirmed_bookings'] ?? 0)) ?>);


new Chart(document.getElementById('bookingChart'),{
    type:'doughnut',
    data:{
        labels:['Active','Completed','Cancelled','Confirmed'],
        datasets:[{
            data:[active, completed, cancelled,confirmed],
            backgroundColor:['#4CAF50','#2196F3','#E53935','#9C27B0'],
            borderWidth:1
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'65%',
        plugins:{
            legend:{ position:'right' },
            datalabels:{
                color:'#fff',
                font:{weight:'bold', size:12},
                formatter:(value,ctx)=>{
                    const sum = ctx.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
                    return sum ? ((value/sum)*100).toFixed(1)+'%' : '';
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
</script>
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