<?php
// session_start([
//     'cookie_lifetime' => 86400, // 1 day
//     'cookie_httponly' => true,
//     'cookie_secure' => isset($_SERVER['HTTPS']),
//     'use_strict_mode' => true
// ]);
// session_start();
include "config.php";
require $_SERVER['DOCUMENT_ROOT']."/rent/includes/session_boot.php";

// include $_SERVER['DOCUMENT_ROOT']."/rent/includes/agent_lock.php";

if(isset($_SESSION['agentLogin']) && $_SESSION['agentLogin']== true){
    echo"<script>
    window.location.href='/rent/agent/agent_dashboard.php';
    </script>";
}
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM agent WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    if($result->num_rows>0){
        $row = mysqli_fetch_assoc($result);
          if (password_verify($password, $row['password'])) {

            if ($row['status'] == 'approved'){
                 session_regenerate_id(true);
            $_SESSION['agentLogin']=true;
            $_SESSION['agent_id']= $row['id'];
            $_SESSION['agent_name']= $row['name'];
             echo "<script>
                alert('Logged in successfully!');
                window.location.href = '/rent/agent/agent_dashboard.php';
            </script>";
            exit;
        }else{
            $error="Your account is not approved by admin yet.";
        }
    
       }
        else{
                $error = "Incorrect password";

        }
    }
    else{
         $error = "Email not registered";
    }
}
$inactive = 900; // 15 minutes
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $inactive)) {
    session_unset();
    session_destroy();
    header("Location: /rent/includes/agent_login.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();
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
            <span>📞 9801010133</span> 
           <span>📧 krishirent@gmail.com</span>
            <div class="auth-links">
                <a href="/rent/includes/login.php">User/Login</a>
                <a href="/rent/includes/agent_login.php">Agent/Login</a>
                <a href="/rent/admin/admin_login.php">Admin/Login</a>
            </div>
        </div>
    <div class="navbar">
        <a href="/rent/index.php" class="logo"><img src="../image/logo.jpg" alt="logo"></img></a>
        <p>Agriculture Equipment Rental Platform </p>
        <ul>
            <li><a href="/rent/index.php">HOME</a></li>
            <li><a href="">CATEGORY</a>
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
    <form action="agent_login.php" method="POST">
      <h2>Agent login</h2>
       <?php if (!empty($error)): ?>
    <div class="error-msg" style=" background: #ffe6e6;
    color: #c0392b;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 12px;
    text-align: center;
    font-size: 14px;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" name="submit" value="login" id="btn">
      <p>Don't have an account? <a href="agent_register.php">register</a></p>
    </form>
  </div>
</div>

</div>
<div class="footer">
            <P>Copyright&copy; 2025,All rights reserved. Krishna Roy, Moli Singh</P>
        </div>
<script src="../js/myscript.js"></>
</body>
</html>
