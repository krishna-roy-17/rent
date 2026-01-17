 <?php
 include "config.php";
 session_start();
include $_SERVER['DOCUMENT_ROOT']."/rent/includes/agent_lock.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // $password =$_POST['password'];
    $phone = $_POST['phone'];
    $license_no =$_POST['license_no'];
    $location = $_POST['location'];
    $sql = "INSERT INTO agent (name, email, password,phone,license_no,location,status) VALUES ('$name','$email','$password','$phone','$license_no','$location','pending')";
    $result = mysqli_query($conn,$sql);
    
    if ($result) {
        header("Location: agent_register.php?success=1");
        exit;
    } else {
        header("Location: agent_register.php?error=1");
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
                <a href="/rent/includes/register.php">User/Login</a>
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
            <li><a href="/rent/index.php#products">SHOP PAGE</a></li>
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
    <form method="POST" action="agent_register.php" id="agentForm">
      <h2>Agent Register</h2>
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input 
          type="tel" 
          name="phone" 
          placeholder="Phone Number" 
          pattern="^(?:\+977|977)?9[78]\d{8}$"
          title="Enter valid Nepal mobile number (e.g. 9812345678 or +9779812345678)"
          required
          >
      <input type=text name="license_no" id="license_no" placeholder="License Number" > 
      <span id="license_error" style="color:red;"></span>

<!-- <script>
const form = document.getElementById('agentForm');
const licenseInput = document.getElementById('license_no');
const errorSpan = document.getElementById('license_error');

form.addEventListener('submit', function(e) {
    const value = licenseInput.value.trim();

    // Regex: XX/20YY/Number
    const pattern = /^([A-Z]{2,5})\/20([0-9]{2})\/([0-9]{1,6})$/;
    const match = value.match(pattern);

    const bsCurrentYear = 2082; // Current Nepali year

    if (!match) {
        // Invalid format
        e.preventDefault();
        errorSpan.textContent = 'License format must be: XX/20YY/Number';
        licenseInput.focus();
        return;
    }

    // Check year
    const adYear = parseInt('20' + match[2]);
    const bsYear = adYear + 57; // Rough AD -> BS conversion

    if (bsYear > bsCurrentYear) {
        e.preventDefault();
        errorSpan.textContent = `Year cannot exceed ${bsCurrentYear} BS`;
        licenseInput.focus();
        return;
    }

    // All good
    errorSpan.textContent = '';
});
</script> -->
      <!-- <textarea name="location" placeholder="Location"></textarea> -->
      <input 
        type="text" 
        name="location" 
        list="cityList" 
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
      <p>Already have an account? <a href="agent_login.php">Login</a></p>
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