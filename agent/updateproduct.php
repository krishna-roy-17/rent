<?php
session_start();
include "../includes/config.php";
if(isset($_SESSION['agent_id'])){
    $sql1 = "select * from categories";
    $result1 = mysqli_query($conn,$sql1);
    if(isset($_GET['equipment_id'])){
        $equipment_id = $_GET['equipment_id'];
        $sql2 = "select * from equipments WHERE id ='$equipment_id'";
        $result2 = mysqli_query($conn,$sql2);
        $row2 = mysqli_fetch_assoc($result2);
    }
    if($_SESSION['agent_name']){
        if(isset($_POST['submit'])){
            $equipment_id = $_GET['equipment_id'];
            $name = $_POST['name'];
            $description = $_POST['description']; 
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $sql3 = "update equipments set name = '$name', description ='$description',rental_price='$price',stock='$stock' where id ='$equipment_id'";
            $result3 = mysqli_query($conn,$sql3);
            if($result3){
                header("Location: displayproduct.php");
            }else{
                echo "Error!:  {conn->error}";
            }
            $image = $_FILES['image']['name'];
            if($image){
                $temp_location = $_FILES['image']['tmp_name'];
                $upload_location = "../image/equipment/";
                $sql4 = "update equipments set name = '$name', description ='$description',rental_price='$price',stock='$stock',image='$image' where id ='$equipment_id'";
                $result4 = mysqli_query($conn,$sql4);
                if($result4){
                    move_uploaded_file($temp_location,$upload_location.$image);
                    header("Location: displayproduct.php");
                }else{
                echo "Error!:  {conn->error}";
            }
            }
            $category_name = $_POST['category_name'];
            if($category_name){
                $sql5 = "update equipments set name = '$name', description ='$description',rental_price='$price',stock='$stock',category_name='$category_name' where id ='$equipment_id'";
                $result5 = mysqli_query($conn,$sql5);
                if($result5){
                    header("Location: displayproduct.php");
                }else{
                echo "Error!:  {conn->error}";
            }
            }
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
             if($available_from){
                $sql6 = "update equipments set name = '$name', description ='$description',rental_price='$price',stock='$stock',available_from='$available_from' where id ='$equipment_id'";
                $result6 = mysqli_query($conn,$sql6);
                if($result6){
                    header("Location: displayproduct.php");
                }else{
                echo "Error!:  {conn->error}";
            }
            }
            if($available_to){
                $sql7 = "update equipments set name = '$name', description ='$description',rental_price='$price',stock='$stock',available_to='$available_to' where id ='$equipment_id'";
                $result7 = mysqli_query($conn,$sql7);
                if($result7){
                    header("Location: displayproduct.php");
                }else{
                echo "Error!:  {conn->error}";
            }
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
    <form action="updateproduct.php?equipment_id=<?php echo $equipment_id;?>" method="POST" enctype="multipart/form-data">
      <h2>Update Equipment</h2>
      <input type="text" name="name" value="<?php echo $row2['name'];?>">
      <textarea name="description" value=""><?php echo $row2['description'];?></textarea>
      <input type="number" name="price" value="<?php echo $row2['rental_price'];?>" >
      <input type="number" name="stock"  value="<?php echo $row2['stock'];?>">
      <!-- <h2>Upload Image Here!</h2> -->
       <img src="../image/equipment/<?php echo $row2['image'];?>" alt="equpment_image"style="height: 60px; margin-left:10px;">
      <input class="e_image" type="file" name="image">
      <!-- <select name="category_id">
            <option value="category_id">category_id</option>
      </select> -->
       <h1>Category Name Is:<?php echo $row2['category_name'];?></h1>
      <select name="category_name">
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
       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo $row2['available_from'];?>"
       required>

       <label>Available To:</label>
        <input type="date" name="available_to"
       id="available_to" value="<?php echo $row2['available_to'];?>"
       required>
    </div>
       
      <input type="submit" name="submit" value="update product" id="btn">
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