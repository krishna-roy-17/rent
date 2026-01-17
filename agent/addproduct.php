<?php
session_start();
include "../includes/config.php";
if(isset($_SESSION['agent_id'])){
    $sql1 = "select * from categories";
    $result1 = mysqli_query($conn,$sql1);
    if($_SESSION['agent_name']){
        if(isset($_POST['submit'])){
            $name = $_POST['name'];
            $description = $_POST['description']; 
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $upload_location = "../image/equipment/";
            $category_name = $_POST['category_name'];
            $available_from = $_POST['available_from'];
            $available_to   = $_POST['available_to'];
            $agent_id = $_SESSION['agent_id'];

            $today = date('Y-m-d');

            if ($available_from <= $today) {
                die("Available From must be a future date");
            }

            if ($available_to <= $available_from) {
                die("Available To must be after Available From");
            }
            $sql = "insert into equipments(name,description,rental_price,stock,image,category_name,agent_id,available_from,available_to)
            values('$name','$description','$price','$stock','$image','$category_name','$agent_id','$available_from','$available_to')";
            
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error!:  {conn->error}";
            }
            else{
                move_uploaded_file($temp_location,$upload_location.$image);
            }
        }
    }
}
else{
    header("location:../index.php");
}

?>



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
   <div class="container">
  <div class="form-box">
    <form action="addproduct.php" method="POST" enctype="multipart/form-data">
      <h2>Add Equipmet</h2>
      <input type="text" name="name" placeholder="Enter Product Name" required>
      <textarea name="description" placeholder="Enter Product Description"></textarea>
      <input type="number" name="price" placeholder="Enter Price/day" required>
      <input type="number" name="stock" placeholder="Enter Stock Number">
      <h2>Upload Image Here!</h2>
      <input class="e_image" type="file" name="image">
      <!-- <select name="category_id">
            <option value="category_id">category_id</option>
      </select> -->
       
      <select name="category_name" required>
    <option value="" disabled selected>-- Select Category --</option>
    <?php while($row = mysqli_fetch_assoc($result1)){ ?>
        <option value="<?php echo $row['name']; ?>">
            <?php echo $row['name']; ?>
        </option>
    <?php } ?>
</select>
        <br>
        <div class="date_box">
       <label>Available From:</label>
       <input type="date" name="available_from"
       id="available_from"
       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
       required>

       <label>Available To:</label>
        <input type="date" name="available_to"
       id="available_to"
       required>
    </div>
       
      <input type="submit" name="submit" value="add product" id="btn">
    </form>
  </div>
</div>

</div>
<script>
    document.getElementById('available_from').addEventListener('change', function () {
    let fromDate = this.value;
    let toInput = document.getElementById('available_to');

    if (fromDate) {
        let minToDate = new Date(fromDate);
        minToDate.setDate(minToDate.getDate() + 1);

        toInput.min = minToDate.toISOString().split('T')[0];
        toInput.value = "";
    }
});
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