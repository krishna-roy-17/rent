<?php
session_start();
include "../includes/config.php";
$sql = "SELECT * FROM agent ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header("Location: /rent/admin/admin_login.php");
    exit();
}


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin/agent request</title>
    <link rel="stylesheet" href="../css/dashboard.css"/>
</head>
<body>
    <div class="dashboard_sidebar">
        <h2><a href="admin_dashboard.php">Admin Dashboard</a></h2>
        <ul>
            <li><a href="agent_request.php">Agent Request</a></li>
            <li><a href="booking_history.php">Booking History</a></li>
            <li><a href="revenue_report.php">Revenue Report</a></li>
            <li><a href="/rent/admin/user_feedback.php">User Feedback</a></li>
            <li><a href="/rent/includes/logout.php">Logout</a></li>            
        </ul>
    </div>
    <div class="dashboard_main">
        <h2>Agent Request</h2>
        <div class="table_box" style="height: 450px; overflow-y: scroll; margin-top:30px;">
            <table class="table table-hover border">
                <thead class="sticky-top">
                    <tr class="bg-dark taxt-light">
                        <th scope="col">sr_no</th>
                        <th scope="col">Name</th>
                        <th scope="col" width="20%">Email</th>
                        <th scope="col">phone</th>
                        <th scope="col">License</th>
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
                        while($row = mysqli_fetch_assoc($result)){
                            echo <<<QUERY
                                    <tr>
                                        <td>$i</td>
                                        <td>{$row['name']}</td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phone']}</td>
                                            <td>{$row['license_no']}</td>
                                            <td>{$row['location']}</td>
                                            <td>{$row['status']}</td>
                                            <td>
                                            <a class="btn" href="approve_agent.php?id={$row['id']}">✅ Approve</a>
                                            <a class="del_btn" href="reject_agent.php?id={$row['id']}">❌ Reject</a>
                                            </td>
                                    </tr>
                                QUERY;
                                        $i++;
                                    }
                                ?>
                                
                            </tbody>
                        </table>



        </div>


    </div>
</body>
</html>