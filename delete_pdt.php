<?php
    include("config/constants.php");
    if(isset($_GET['id']) && isset($_GET['image'])){
        $pdt_id = intval($_GET['id']);
        $pdt_img = $_GET['image'];
        
        if(!empty($pdt_img)){
            $file_path = "images/product/$pdt_img";
            $remove_img = unlink($file_path);
            if(!$remove_img){
                die("Failed to delete image". mysqli_error($conn));
            }
        }

        $delete_pdt = "DELETE FROM products WHERE id=$pdt_id";
        $execute = mysqli_query($conn, $delete_pdt);
        if($execute){
            $_SESSION['delete_pdt'] = "product deleted successfully";
            header("Location:".SITEURL."view_product.php");
        }else{
            die("Failed execution: ". mysqli_error($conn));
        }

    }else{
        header("Location:".SITEURL. "view_product.php");
        exit();
    }