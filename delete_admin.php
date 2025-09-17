<?php 
    include("config/constants.php");
    if(isset($_GET['id']) && isset($_GET['image'])){
        $admin_id = intval($_GET['id']);
        $admin_img = $_GET['image'];
        //delete image
        if(!empty($admin_img) && file_exists("images/admin/$admin_img")){
            unlink("images/admin/$admin_img");
        }


        $sql = "delete from admin where id=$admin_id";
        $res = mysqli_query($conn, $sql);
        if($res){
            $_SESSION['delete_admin'] = "Admin deleted";
            header("Location:".SITEURL."view_admin.php");
            exit();
        }else{
            die("Failed query" . mysqli_error($conn));
        }
    }else{
        header("Location:".SITEURL."view_admin.php");
    }
?>