<?php 
    ob_start();
    include("config/constants.php"); 

    if(isset($_GET['id'])){
        $user_id = $_GET['id'];
        $sql = "DELETE FROM stock_user WHERE id=$user_id";
        $res = mysqli_query($conn, $sql);
        if($res){
            $_SESSION['user_deleted'] = "user deleted successfully";
            header("Location:".SITEURL.'product_user.php');
        }
    }else{
        header("Location:".SITEURL.'product_user.php');
    }
?>