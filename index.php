<?php
// include $_SERVER['DOCUMENT_ROOT']."/rent/includes/agent_lock.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 0,
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']),
    'samesite' => 'Lax'
]);

session_start();

// Regenerate session every 15 min
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 900) {
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}

// Auto logout after 15 min idle
$inactive = 3600;
if (
    isset($_SESSION['LAST_ACTIVITY'], $_SESSION['userLogin']) &&
    time() - $_SESSION['LAST_ACTIVITY'] > $inactive
) {
    session_unset();
    session_destroy();
    header("Location: /rent/includes/login.php");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();


// include $_SERVER['DOCUMENT_ROOT']."/rent/includes/user_lock.php";

include('includes/config.php');

if (isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] === true) {
    header("Location: /rent/admin/admin_dashboard.php");
    exit();
}
if (isset($_SESSION['agentLogin']) && $_SESSION['agentLogin'] === true) {
    header("Location: /rent/agent/agent_dashboard.php");
    exit();
}
// if (isset($_SESSION['userLogin'])) {
//     header("Location: /rent/index.php");
//     header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
    
//     exit();
// }
$sql = "
SELECT e.*,
(
    SELECT IFNULL(SUM(b.quantity),0)
    FROM bookings b
    WHERE b.e_id = e.id
      AND b.status='confirmed'
      AND CURDATE() BETWEEN b.booking_from AND b.booking_to
) AS booked_now,

(
    SELECT MAX(b.booking_to)
    FROM bookings b
    WHERE b.e_id = e.id
      AND b.status='confirmed'
      AND b.booking_to >= CURDATE()
) AS next_available

FROM equipments e
ORDER BY e.id DESC
LIMIT 8

";

$result = mysqli_query($conn, $sql);
?>
<?php if(isset($_SESSION['userLogin']) || isset($_SESSION['agentLogin']) || isset($_SESSION['adminLogin'])){ ?>
<!-- <script>
history.pushState(null,null,location.href);
window.onpopstate=function(){
    history.go(1);
};
</script> -->
<?php } ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agriculture Equipment Rental</title>
    <link rel="stylesheet" href="./css/index_style.css"/>
    <!-- <link rel="stylesheet" href="./css/register.css"/> -->
     <script>
        const isUserLoggedIn = <?= isset($_SESSION['userLogin']) ? 'true' : 'false' ?>;
    </script>

</head>
<body>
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
        <a href="index.php" class="logo"><img src="./image/logo.jpg" alt="logo"></img></a>
        <p>Agriculture Equipment Rental Platform </p>
        <ul>
            <li><a href="index.php">HOME</a></li>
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

    <div class="b1">
    <div class="quotes">
    <h1>SMART AGRICULTURE EQUIPMENT RENTAL</h1>
<p>Rent modern farming tools and machinery to boost productivity and reduce costs</p>
    <a class="details" href="/rent/about/aboutus.php">VIEW DETAILS</a>
    <!-- <button class="vcourse">view courses</button> -->
    </div>
  </div>

  <section class="fpage">
        <div class="Features_page">
            <h1>FEATURES</h1>
            <p>Our features and Supports..</p>  
        </div>
        <div class="list_features">
            <div class="list_of_second_div">
                <div class="fc_image" id="truck_image">
                    <img src="./image/truck-icon.png" alt="">
                </div>
                <div class="text">
                    <h2>FREE SHIPPING</h2>
                    <p>ON BOOKING OVER 5000</p>
                </div>
            </div>
            <div class="list_of_second_div">
                <div class="fc_image" id="fresh_image">
                    <img src="./image/ready-icon.jpg" alt="">
                </div>
                <div class="text">
                    <h2>ALWAYS READY</h2>
    <p>EQUIPMENT AVAILABLE ON DEMAND</p>
                </div>
            </div>
            <div class="list_of_second_div">
                <div class="fc_image" id="quality_image">
                    <img src="./image/quality-icon.png" alt="">
                </div>
                <div  class="text">
                     <h2>SUPERIOR QUALITY</h2>
                    <p>QUALITY EQUIPMENT</p>
                </div>
            </div>
            <div class="list_of_second_div">
                <div class="fc_image"id="support_image">
                    <img src="./image/support-icon.png" alt="">
                </div>
                <div class="text">
                       <h2>SUPPORT</h2>
                    <p>24/7 SUPPORT</p>
                </div>
            </div>
        </div>

    </section>


    <section class="p_page" id="products">
         <div class="products_page">
            <h1>FEATURED PRODUCTS</h1>
            <!-- <p>Our Products..</p>   -->
        </div>
        <div class="f_product">
    <div class="carousel-container">
      <button class="nav-arrow left">‹</button>
      <div class="carousel-track">
        <div class="card" data-index="0">
  <a href="/rent/category/product_detail.php?id=75">
    <img src="./image/equipment/combine.jpg" alt="Combine">
  </a>
</div>

<div class="card" data-index="1">
  <a href="/rent/category/product_detail.php?id=80">
    <img src="./image/equipment/seed cleaner.jpg" alt="Seed Cleaner">
  </a>
</div>

<div class="card" data-index="2">
  <a href="/rent/category/product_detail.php?id=81">
    <img src="./image/equipment/jet pump.jpg" alt="jet pump">
  </a>
</div>

<div class="card" data-index="3">
  <a href="/rent/category/product_detail.php?id=67">
    <img src="./image/equipment/tiller.webp" alt="Tiller">
  </a>
</div>

<div class="card" data-index="4">
  <a href="/rent/category/product_detail.php?id=83">
    <img src="./image/equipment/diesel power generator.jpg" alt="diesel power generator">
  </a>
</div>

      </div>
      <button class="nav-arrow right">›</button>
    </div>


    <div class="dots">
      <div class="dot active" data-index="0"></div>
      <div class="dot" data-index="1"></div>
      <div class="dot" data-index="2"></div>
      <div class="dot" data-index="3"></div>
      <div class="dot" data-index="4"></div>
      <!-- <div class="dot" data-index="5"></div> -->
    </div>
</div>

  <div class="ourproducts_page">
            <h1>Our Products</h1>
            <!-- <p>Our features and Supports..</p>   -->
        </div>
        <div class="container">
            <!-- Product 1 -->
              <?php
              $isUserLoggedIn = isset($_SESSION['userLogin']) && $_SESSION['userLogin'] === true;
            while($row=mysqli_fetch_assoc($result))
            {
                ?>
                <div class="listproduct">
                    <div class="item">
                    <img src="./image/equipment/<?php echo $row['image']  ?>" class="listproduct-img-top" alt="equipment">
                    <h5 class="listproduct-title"><?php echo $row['name']  ?></h5>
                    <div class="price"><?php echo $row['rental_price']?>/day</div>
<div class="available">
<?php
$stock   = (int)$row['stock'];          // total items
$booked  = (int)$row['booked_now'];     // total booked today
$available = $stock - $booked;

if ($available > 0) {
    // Some quantity is free
    echo "<p style='color:green;'>$available Available</p>";
} else {
    // All items are booked
    if (!empty($row['next_available'])) {
        $next = date("d M Y", strtotime($row['next_available'] . " +1 day"));
        echo "
<p style='color:red; font-weight:bold;'>Booked:</p><br>
<p style='color:green;'>Available from $next</p>
";

    } else {
        echo "<p style='color:red;'>Booked</p>";
    }
}
?>
</div>



                   <button type="button" class="rent-btn" id="rentBtn" onclick="<?php 
                          if ($isUserLoggedIn) {
                              echo "window.location.href='includes/booking.php?id=".$row['id']."'"; 
                          } else {
                              echo "window.location.href='/rent/includes/login.php'";
                          }
                          ?>">Rent Now</button>
                   <button type="button" class="rent-btn" id="detailBtn" onclick="window.location.href='/rent/category/product_detail.php?id=<?php echo $row['id']; ?>'">More Details</button>
                </div>
            </div>

            <?php
            }

            ?>
            

        </div>
    </section>  

  <section class="cpage" id="mainContent">
    <div class="contact_page">
      <h2>Contact Us</h2>
    </div>
    <div class="contact_container">
            <div class="textbox">
                <h2>KRISHIRENT</h2>
                <p>KrishiRent is a next-generation agricultural rental platform committed to making farming more accessible, affordable, and efficient. By connecting farmers with verified 
                    landowners, equipment providers, and agri-service professionals, we eliminate the high costs of ownership and offer flexible, on-demand access to 
                    essential farming resources. Backed by a mission to empower rural communities and modernize agriculture, KrishiRent ensures transparent pricing, 
                    timely delivery, and full support—making us the trusted partner for farmers, cooperatives, and agribusinesses across the region.</p>
            </div>

      <div class="contactInfo">

        <!-- Email -->
        <div class="box contact-item">
            <div class="icon_box">
          <svg aria-hidden="true" focusable="false" class="icon" xmlns="http://www.w3.org/2000/svg"
               viewBox="0 0 512 512">
            <path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4
                     c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448
                     c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/>
          </svg>
                        </div>
          <div class="text">
            <h3>Email:</h3>
            <p>krishirent7@gmail.com</p>
          </div>
        </div>

        <!-- Phone -->
        <div class="box contact-item">
            <div class="icon_box">
          <svg aria-hidden="true" focusable="false" class="icon" xmlns="http://www.w3.org/2000/svg"
               viewBox="0 0 512 512">
            <path d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28
                     l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9
                     l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512
                     c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z"/>
          </svg>
                        </div>
          <div class="text">
            <h3>Phone Number:</h3>
            <p>+977-21-590231 / +977-21-591231</p>
          </div>
        </div>

          <div class="box contact-item feedback-box">
            <div class="icon_box">
          <svg aria-hidden="true" class="icon" viewBox="0 0 512 512">
             <path d="M512 240c0 114.9-114.6 208-256 208c-37.1 0-72.3-6.4-104.1-17.9c-11.9 8.7-31.3 20.6-54.3 30.6
                     C73.6 471.1 44.7 480 16 480c-6.5 0-12.3-3.9-14.8-9.9c-2.5-6-1.1-12.8 3.4-17.4
                     l0 0 0 0 0 0 0 0 .3-.3c.3-.3 .7-.7 1.3-1.4c1.1-1.2 2.8-3.1 4.9-5.7
                     c4.1-5 9.6-12.4 15.2-21.6c10-16.6 19.5-38.4 21.4-62.9
                     C17.7 326.8 0 285.1 0 240
                     C0 125.1 114.6 32 256 32
                     s256 93.1 256 208z"/>
          </svg>
                        </div>
          <div class="text">
            <h3>Feedback:</h3>
            <p>We value your feedback! Please send us a message.</p>
          </div>
        </div>
        <!-- Map Marker / Address -->
        <div class="box contact-item">
            <div class="icon_box">
          <svg aria-hidden="true" focusable="false" class="icon" xmlns="http://www.w3.org/2000/svg"
               viewBox="0 0 384 512">
            <path d="M172.268 501.67C26.97 291.031 0 269.413 0 192
                     0 85.961 85.961 0 192 0s192 85.961 192 192
                     c0 77.413-26.97 99.031-172.268 309.67
                     -9.535 13.774-29.93 13.773-39.464 0z"/>
          </svg>
                        </div>
          <div class="text">
            <h3>Address:</h3>
            <p>Main Road, Biratnagar‑09</p>
          </div>
        </div>

        <!-- Embedded Map -->
        <div class="box contact-item">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3634.6683758096947!2d87.2758663937576!3d26.44841061075164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef744969ab93ff%3A0xcdfeaa99bb5e0ce7!2z4KS54KS_4KSu4KS-4KSy4KSvIOCkpuCksOCljeCktuCkqCDgpJXgpLLgpYfgpJwsIOCkteCkv-CksOCkvuCkn-CkqOCkl-CksA!5e0!3m2!1sne!2snp!4v1724779930371!5m2!1sne!2snp"
                  width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

      </div>


    </div>
    <!-- Feedback Popup Form -->
      
<div id="feedbackModal" class="modal">
  <div class="modal-content">
    
    <span class="close">&times;</span>
    <h2>Send Us Your Feedback</h2>
 <?php if(isset($_SESSION['userLogin'])): ?>
<form method="POST" action="/rent/includes/submit_feedback.php" id="feedbackForm">

    <label>Select Booking</label>
    <select name="b_id" required>
        <option value="">-- Select Completed Booking --</option>

        <?php
        $uid = $_SESSION['user_id'];

       $q = "
SELECT b.b_id, e.name, b.booking_to
FROM bookings b
JOIN equipments e ON b.e_id = e.id
LEFT JOIN feedback f ON f.b_id = b.b_id
WHERE b.u_id = $uid
AND b.status = 'completed'
AND f.b_id IS NULL
ORDER BY b.booking_to DESC
";


        $res = mysqli_query($conn, $q);
        while($r = mysqli_fetch_assoc($res)){
            echo "<option value='{$r['b_id']}'>
                    {$r['name']} (Returned: ".date('d M Y',strtotime($r['booking_to'])).")
                  </option>";
        }
        ?>
    </select>

    <label>Rating</label>
    <select name="rating" required>
        <option value="5">★★★★★</option>
        <option value="4">★★★★</option>
        <option value="3">★★★</option>
        <option value="2">★★</option>
        <option value="1">★</option>
    </select>

    <label>Message</label>
    <textarea name="comment" required></textarea>

    <button type="submit">Submit Feedback</button>
</form>

<?php else: ?>
<!-- <p style="color:red;">Please <a href="/rent/includes/login.php">login</a> to send booking feedback.</p> -->
 <?php endif; ?>
  </div>
</div>
          

  </section>
       
        <div class="footer">
            <P>Copyright&copy; 2025,All rights reserved. Krishna Roy, Moli Singh</P>
        </div>
<script src="./js/myscript.js"></script>

</body>
</html>