<?php
include "../includes/config.php";
// include $_SERVER['DOCUMENT_ROOT']."/rent/includes/admin_lock.php";
require $_SERVER['DOCUMENT_ROOT']."/rent/includes/session_boot.php";

if(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']== true){
    echo"<script>
    window.location.href='admin_dashboard.php';
    </script>";
}
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch admin by email
    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Check password
        if ($row['password'] == $password) {
             session_regenerate_id(true);
            $_SESSION['adminLogin']=true;
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['email'];

            echo "<script>
                alert('Admin logged in successfully!');
                window.location.href = '/rent/admin/admin_dashboard.php';
            </script>";
            exit;
        } else {
            echo "<script>alert('Wrong password');</script>";
        }
    } else {
        echo "<script>alert('Admin account not found');</script>";
    }
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login</title>
  <link rel="stylesheet" href="../css/register.css"/>
</head>
<body>
  <div class="b1">
         <div class="contact">
            <span>📞 7984120198</span> 
            <span>📧 krishirent@gmail.com</span>
            <div class="auth-links">
                <a href="/rent/includes/login.php">User/Login</a>
                <a href="/rent/includes/agent_login.php">Agent/Login</a>
                <a href="admin_login.php">Admin/Login</a>
            </div>
        </div>
    <div class="navbar">
        <a href="/rent/index.php" class="logo"><img src="../image/logo.jpg" alt="logo"></img></a>
        <p>Agriculture Equipment Rental Platform </p>
        <ul>
            <li><a href="/rent/index.php">HOME</a></li>
            <li><a href="#">CATEGORY</a>
            <div class="dropdown">
              <input type="text" id="categorySearch" placeholder="Search category...">
                <ul id="categoryList">
                    <li><a href="../category/lawn_and_gardening.php">Lawn and Gardening</a></li>
                    <li><a href="../category/hand_tools.php">Hand Tools</a></li>
                    <li><a href="../category/earth_auger.php">Earth Auger</a></li>
                    <li><a href="../category/harvestors.php">Harvesters</a></li>
                    <li><a href="../category/sprayers.php">Sprayers</a></li>
                    <li><a href="../category/post_harvest.php">Post Harvest</a></li>
                    <li><a href="../category/water_pump.php">Water Pump</a></li>
                    <li><a href="../category/lightening_and_electric.php">Lightening and Electric</a></li>
                    <li><a href="../category/brush_cutter.php">Brush Cutters</a></li>
                </ul>
            </div>

            </li>
            <li><a href="/rent/about/aboutus.php">ABOUT</a></li>
            <li><a href="/rent/index.php#products">RENT PAGE</a></li>
            <li><a href="/rent/index.php#mainContent">CONTACT US</a></li>


        </ul>
    </div>

  <div class="container">
  <div class="form-box">
    <form action="admin_login.php" method="POST">
      <h2>Admin login</h2>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" name="submit" value="login" id="btn">
      <!-- <p>Don't have an account? <a href="agent_register.php">register</a></p> -->
    </form>
  </div>
</div>

</div>
<div class="footer">
            <P>Copyright&copy; 2025,All rights reserved. Krishna Roy, Moli Singh</P>
        </div>
<script src="../js/myscript.js"></script>
</body>
</html>
