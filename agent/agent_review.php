<?php
session_start();
include "../includes/config.php";

if (!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true) {
    header("Location: /rent/admin/admin_login.php");
    exit();
}

// Prevent back-button cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
// if(isset($_GET['seen']))
// {
//     $frm_data =filteration($_GET);
//     if($frm_data['seen']=='all'){

//     }else{
//         $q = "UPDATE feedback SET seen=? Where f_id=?";
//         $values = [1,$frm_data['seen']];
//         if(update($q,$values,'ii')){
//             alert('success','Mark as read');
//         }else{
//             alert('error','Operation failed');
//         }
//     }
// }
if (isset($_GET['seen'])) {

    if ($_GET['seen'] === 'all') {

        $q = "UPDATE feedback SET seen = 1";
        if (mysqli_query($conn, $q)) {
            echo "<script>alert('All feedback marked as read');</script>";
        } else {
            echo "<script>alert('Operation failed');</script>";
        }

    } else {

        $f_id = (int) $_GET['seen'];
        $q = "UPDATE feedback SET seen = 1 WHERE f_id = $f_id";

        if (mysqli_query($conn, $q)) {
            echo "<script>alert('Marked as read');</script>";
        } else {
            echo "<script>alert('Operation failed');</script>";
        }
    }
}
// if (isset($_GET['del'])) {

//     if ($_GET['del'] === 'all') {

//         $q = "DELETE FROM feedback" ;
//         if (mysqli_query($conn, $q)) {
//             echo "<script>alert('All feedback deleted successfully');</script>";
//         } else {
//             echo "<script>alert('Delete Operation failed');</script>";
//         }

//     } else {

//         $f_id = (int) $_GET['del'];
//         $q = "DELETE FROM feedback WHERE f_id = $f_id";

//         if (mysqli_query($conn, $q)) {
//             echo "<script>alert('Feedback deleted successfuly');</script>";
//         } else {
//             echo "<script>alert('Delete Operation failed');</script>";
//         }
//     }
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User feedback</title>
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
        <h2>USER FEEDBACK</h2>
        <div class="btn_box" >
            <a href='?seen=all' class='btn' style="margin-right:0px;"> Mark all read</a>
            <!-- <a href='?del=all' class='del_btn'> Delete all</a> -->
        </div>
        <div class="table_box" style="height: 450px; overflow-y: scroll;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th scope="col">sr_no</th>
                        <th scope="col">Name</th>
                        <th scope="col">Equipment</th>
                        <th scope="col">Rating</th>
                        <th scope="col" width="30%">Message</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php
                      $agent_id = $_SESSION['agent_id'];

                        $q = "
                        SELECT 
                            f.f_id,
                            f.message,
                            f.rating,
                            f.date,
                            f.seen,
                            u.name AS user_name,
                            e.name AS equipment_name
                        FROM feedback f
                        JOIN bookings b ON f.b_id = b.b_id
                        JOIN equipments e ON b.e_id = e.id
                        JOIN users u ON f.u_id = u.id
                        WHERE e.agent_id = $agent_id
                        ORDER BY f.f_id DESC
                        ";

                        $data = mysqli_query($conn,$q);
                      $i = 1;
                        while($row = mysqli_fetch_assoc($data)){

                            $seenBtn = "";
                            if($row['seen'] != 1){
                                $seenBtn = "<a href='?seen={$row['f_id']}' class='btn'>Mark Read</a>";
                            }

                            $seenBtn .= " <a href='?del={$row['f_id']}' class='del_btn'>Delete</a>";
                             $status = ($row['seen'] == 1)
                                ? "<span style='color:green;font-weight:600;'>Read</span>"
                                : "<span style='color:red;font-weight:600;'>Unread</span>";
                            echo "
                            <tr>
                                <td>{$i}</td>
                                <td>{$row['user_name']}</td>
                                <td>{$row['equipment_name']}</td>
                                <td>{$row['rating']} ⭐</td>
                                <td>{$row['message']}</td>
                                <td>{$row['date']}</td>
                                <td>{$status}</td>
                                <td>{$seenBtn}</td>
                            </tr>
                            ";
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