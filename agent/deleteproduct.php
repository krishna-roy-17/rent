<?php
session_start();
include "../includes/config.php";
if(!isset($_SESSION['agentLogin']) || $_SESSION['agentLogin'] !== true){
    echo"<script>
    window.location.href='/rent/includes/agent_login.php';
    </script>";
    exit();
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
if(isset($_SESSION['agent_id'])){
    if($_SESSION['agent_name']){
        if(isset($_GET['equipment_id'])){
            $equipment_id = $_GET['equipment_id'];
            $sql = "DELETE FROM equipments Where id = '$equipment_id'";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error!: {$conn->error}";
                
            }else{
                echo "<script>
                alert('Deleted successfully');
                window.location.href = 'displayproduct.php';
            </script>";
            exit();
            }
        
        }
    }
}else{
        header("Location: ../index.php");

}