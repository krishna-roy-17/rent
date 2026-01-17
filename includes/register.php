 <?php
 include "config.php";
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // $password =$_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $sql = "INSERT INTO users (name, email, password,phone,address) VALUES ('$name','$email','$password','$phone','$address')";
    $result = mysqli_query($conn,$sql);
    
   if ($result) {
        header("Location: register.php?success=1");
        exit;
    } else {
        header("Location: register.php?error=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>register</title>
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
    <?php if (isset($_GET['success'])): ?>
          <script>alert("Registration successful!");</script>
        <?php elseif (isset($_GET['error'])): ?>
          <script>alert("Error: Unable to register. Please try again.");</script>
        <?php endif; ?>
    <form action="register.php" method="POST">
      <h2>Register</h2>
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="tel" name="phone" placeholder="Phone Number" pattern="^(?:\+977|977)?9[78]\d{8}$"required>
      <!-- <textarea name="address" placeholder="Address"></textarea> -->
        <input 
        type="text" 
        name="address" 
        list="cityList" 
         autocomplete="off"
        placeholder="Type or select city" 
        required
        >

<datalist id="cityList">
  <option value="Kathmandu">
  <option value="Lalitpur">
  <option value="Bhaktapur">
  <option value="Pokhara">
  <option value="Chitwan">
  <option value="Butwal">
  <option value="Bhairahawa">
  <option value="Biratnagar">
  <option value="Dharan">
  <option value="Itahari">
  <option value="Janakpur">
  <option value="Birgunj">
  <option value="Hetauda">
  <option value="Nepalgunj">
  <option value="Dhangadhi">
</datalist>
      <input type="submit" name="submit" value="sign up" id="btn">
      <p>Already have an account? <a href="login.php">Login</a></p>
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



