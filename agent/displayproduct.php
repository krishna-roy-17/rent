<?php
session_start();
include "../includes/config.php";

/* LOGIN CHECK */
if (!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true) {
    header("location:/rent/includes/agent_login.php");
    exit();
}

/* PREVENT BACK BUTTON CACHE */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* AGENT ID */
if (!isset($_SESSION['agent_id'])) {
    header("location:../index.php");
    exit();
}

$agent_id = $_SESSION['agent_id'];   // ✅ THIS WAS MISSING

/* FETCH ONLY LOGGED-IN AGENT DATA */
$sql = "SELECT * FROM equipments WHERE agent_id = '$agent_id' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
s



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>agent_dashboard</title>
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
        <h2>Equipments</h2>
        <div class="add_btn_box">
            <a href='addproduct.php' class='btn'">Add Equipment</a>
            <!-- <a href='?del=all' class='del_btn'> Delete all</a> -->
        </div>
        <div class="table_box" style="height: 600px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th scope="col">sr_no</th>
                        <th scope="col">Name</th>
                        <th scope="col" width="40%">Description</th>
                        <th scope="col">Rental Price</th>
                        <th scope="col">Stock</th>
                        <th scope="col" width="15%">Image</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Available From</th>
                        <th scope="col">Available To</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>

                    </tr>
                </thead> 
                <tbody>
                    <?php
                        $i = 1;
                        while($row =mysqli_fetch_assoc($result)){

                        ?>
                                <tr>
                                   <td><?php echo $i ?></td>
                                    <td><?php echo $row['name']?></td>
                                    <td><?php echo $row['description']?></td>
                                    <td><?php echo $row['rental_price']?></td>
                                    <td><?php echo $row['stock']?></td>
                                    <td><img src="../image/equipment/<?php echo $row['image']?>"></td>
                                    <td><?php echo $row['category_name']?></td>
                                    <td>
                                        <?php
                                        echo date("d M Y", strtotime($row['available_from']))?>
                                        </td>
                                    <td><?php echo date("d M Y", strtotime($row['available_to']));
                                                ?>
                                                </td>
                                    <td><a class="btn" href="updateproduct.php?equipment_id=<?php echo $row['id'] ?>">Update</a></td>
                                    <td><a class="del_btn" href="deleteproduct.php?equipment_id=<?php echo $row['id'] ?>">Delete</a></td>
                                </tr>
                        <?php 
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