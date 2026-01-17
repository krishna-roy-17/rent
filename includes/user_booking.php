<?php
session_start();
include "../includes/config.php";

/* User login check */
if (!isset($_SESSION['userLogin']) || $_SESSION['userLogin'] !== true) {
    header("Location: /rent/includes/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Logged-in user

/* Fetch bookings for current user */
$sql = "
SELECT 
    b.b_id,
    b.quantity,
    b.booking_from,
    b.booking_to,
    b.total_cost,
    b.status,
    b.booking_date,
    e.name AS equipment_name,
    e.image,
    e.rental_price
FROM bookings b
JOIN equipments e ON b.e_id = e.id
WHERE b.u_id = $user_id
ORDER BY b.booking_date DESC
";

$result = mysqli_query($conn, $sql);

/* Prevent browser caching */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="../css/index_style.css"/>
</head>
<body style="display:flex;flex-direction:column;height:100%;">
<div class="wrap">
         <div class="contact">
            <span>📞 9801010133</span> 
            <span>📧 krishirent@gmail.com</span>
            <div class="auth-links">
                <?php
                // session_start();
                if (isset($_SESSION['userLogin']) && $_SESSION['userLogin'] === true) {
    $username = htmlspecialchars($_SESSION['user_name']);
    echo <<<HTML
    <div class="profile-dropdown">
       <button type="button" class="profile-btn" id="profileBtn">
    $username ⌄
</button>
        <ul class="dropdown-menu" id="profileMenu">
            <li><a href="/rent/includes/user_booking.php">Booking</a></li>
            <li><a href="/rent/includes/logout.php">Logout</a></li>
        </ul>
    </div>
HTML;
} else {
    echo <<<HTML
        <a href="/rent/includes/login.php">User/Login</a>
        <a href="/rent/includes/agent_login.php">Agent/Login</a>
        <a href="/rent/admin/admin_login.php">Admin/Login</a>
HTML;
}
?>

               
            </div>
        </div>
    <div class="navbar">
        <a href="index.php" class="logo"><img src="../image/logo.jpg" alt="logo"></img></a>
        <p>Agriculture Equipment Rental Platform </p>
        <ul>
            <li><a href="/rent/index.php">HOME</a></li>
            <li><a href="">CATEGORY</a>
            <div class="dropdown">
              <input type="text" id="categorySearch" placeholder="Search category...">
                <ul id="categoryList">
    <li><a href="/rent/category/category.php?category=Lawn and Gardening">Lawn and Gardening</a></li>
    <li><a href="/rent/category/category.php?category=Hand Tools">Hand Tools</a></li>
    <li><a href="/rent/category/category.php?category=Earth Auger">Earth Auger</a></li>
    <li><a href="/rent/category/category.php?category=Harvesters">Harvesters</a></li>
    <li><a href="/rent/category/category.php?category=Sprayers">Sprayers</a></li>
    <li><a href="/rent/category/category.php?category=Post Harvest">Post Harvest</a></li>
    <li><a href="/rent/category/category.php?category=Water Pump">Water Pump</a></li>
    <li><a href="/rent/category/category.php?category=Lightening and Electric">Lightening and Electric</a></li>
    <li><a href="/rent/category/category.php?category=Brush Cutters">Brush Cutters</a></li>
</ul>

            </div>

            </li>
            <li><a href="/rent/about/aboutus.php">ABOUT</a></li>
            <li><a href="index.php#products">RENT PAGE</a></li>
            <li><a href="index.php#mainContent">CONTACT US</a></li>


        </ul>
    </div>
</div>

<div class="title" style=' text-align: center;
    margin: 110px 0px 8px;
    color: green;'>
    <h1>My Bookings</h1>
</div>

<div class="b_container">
    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="b_listproduct">
                <div class="b_item">
                    <img src="../image/equipment/<?php echo htmlspecialchars($row['image']); ?>" class="listproduct-img-top" alt="equipment">
                    <h5 class="b_listproduct-title"><?php echo htmlspecialchars($row['equipment_name']); ?></h5>
                    <div class="price"><?php echo htmlspecialchars($row['rental_price']); ?>/day</div>
                    <div class="b_booking-details">
                        <p style='color:black';><strong>Quantity:</strong> <?php echo (int)$row['quantity']; ?></p>
                        <p style='color:black';><strong>From:</strong> <?php echo date("d M Y", strtotime($row['booking_from'])); ?></p>
                        <p style='color:black';><strong>To:</strong> <?php echo date("d M Y", strtotime($row['booking_to'])); ?></p>
                        <p style='color:black';><strong>Total cost:</strong> <?php echo (int)$row['total_cost']; ?></p>

                        <p;><strong style='color:black'>Status:</strong> 
                          <?php 
$status = $row['status'];

if ($status == 'confirmed') {
    echo "<span style='color:green;'>Confirmed</span>";
}
elseif ($status == 'active') {
    echo "<span style='color:blue;'>Active</span>";
}
elseif ($status == 'completed') {
    echo "<span style='color:#555555;'>Completed</span>";
}
elseif ($status == 'pending') {
    echo "<span style='color:#FF8C00;'>Pending</span>";
}
elseif ($status == 'cancelled') {
    echo "<span style='color:red;'>Cancelled</span>";
}
else {
    echo "<span>Unknown</span>";
}
?>
                        </p;>
                        <p style='color:black'><strong>Booked on:</strong> <?php echo date("d M Y", strtotime($row['booking_date'])); ?></p>

                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;color:red;">You have no bookings yet.</p>
    <?php endif; ?>
</div>
<div class="b_footer" style="margin-top: auto;
    background: #222;
    color: #fff;
    padding: 12px;
    text-align: center;">
            <P>Copyright&copy; 2025,All rights reserved. Krishna Roy, Moli Singh</P>
        </div>
<script src="../js/myscript.js"></script>

</body>
</html>
