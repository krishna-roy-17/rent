<?php
    include "../includes/config.php";
    $sql = "SELECT * from equipments where category_name = 'Earth Auger'";
    $result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agriculture Equipment Rental</title>
    <link rel="stylesheet" href="/rent/css/category.css"/>
</head>
<body>
    <div class="wrap">
         <div class="contact">
            <span>📞 7984120198</span> 
            <span>📧 krishirent@gmail.com</span>
            <div class="auth-links">
                <a href="/rent/includes/login.php">User/Login</a>
                <a href="/rent/includes/agent_login.php">Agent/Login</a>
                <a href="/rent/admin/admin_login.php">Admin/Login</a>
            </div>
        </div>
    <div class="navbar">
        
        <a href="../index.php" class="logo"><img src="../image/logo.jpg" alt="logo"/></a>
        <p>Agriculture Equipment Rental Platform </p>
        <ul>
            <li><a href="../index.php">HOME</a></li>
            <li><a href="">CATEGORY</a>
            <div class="dropdown">
            <input type="text" id="categorySearch" placeholder="Search category...">
                <ul id="categoryList">
                    <li><a href="lawn_and_gardening.php">Lawn and Gardening</a></li>
                    <li><a href="hand_tools.php">Hand Tools</a></li>
                    <li><a href="earth_auger.php">Earth Auger</a></li>
                    <li><a href="harvestors.php">Harvesters</a></li>
                    <li><a href="sprayers.php">Sprayers</a></li>
                    <li><a href="post_harvest.php">Post Harvest</a></li>
                    <li><a href="water_pump.php">Water Pump</a></li>
                    <li><a href="lightening_and_electric.php">Lightening and Electric</a></li>
                    <li><a href="brush_cutter.php">Brush Cutters</a></li>
                </ul>
            </div>

            </li>
            <li><a href="/rent/about/aboutus.php">ABOUT</a></li>
            <li><a href="/rent/index.php#products">RENT PAGE</a></li>
                    <li><a href="/rent/index.php#mainContent">CONTACT US</a></li>

            


        </ul>
    </div>
</div>
    <div class="b1">
    <div class="quotes">
    <h1>Earth Augers</h1>
    <p>Equipment</p>
    
    </div>
    </div>
</div>
<!-- <div class="ourproducts_page">
            <h1>Our Products</h1>
            
        </div> -->
        <div class="container">
            <?php
            while($row=mysqli_fetch_assoc($result))
            {
                ?>
                <div class="listproduct">
                    <div class="item">
                    <img src="../image/equipment/<?php echo $row['image']  ?>" class="listproduct-img-top" alt="equipment">
                    <h5 class="listproduct-title"><?php echo $row['name']  ?></h5>
                    <div class="price"><?php echo $row['rental_price']?>/day</div>
                    <button type="button" class="rent-btn" id="rentBtn">Rent Now</button>
                   <button type="button" class="rent-btn" id="detailBtn">More Details</button>
                </div>
            </div>

            <?php
            }

            ?>
            
        </div>

</div>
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

        
        <div class="box contact-item">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3634.6683758096947!2d87.2758663937576!3d26.44841061075164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef744969ab93ff%3A0xcdfeaa99bb5e0ce7!2z4KS54KS_4KSu4KS-4KSy4KSvIOCkpuCksOCljeCktuCkqCDgpJXgpLLgpYfgpJwsIOCkteCkv-CksOCkvuCkn-CkqOCkl-CksA!5e0!3m2!1sne!2snp!4v1724779930371!5m2!1sne!2snp"
                  width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

      </div>


    </div>
    
<div id="feedbackModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Send Us Your Feedback</h2>
    <form id="feedbackForm">
      <label for="name">Name:</label>
      <input type="text" id="name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" required>

      <label for="message">Message:</label>
      <textarea id="message" rows="4" required></textarea>

      <button type="submit">Send</button>
    </form>
  </div>
</div>
          

  </section>

        <div class="footer">
            <P>Copyright&copy; 2025,All rights reserved. Krishna Roy, Moli Singh</P>
        </div>

<script src="../js/myscript.js"></script>

</body>
</html>

