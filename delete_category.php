<?php include("config/constants.php") ?>
<?php
    if(isset($_GET['id'])){
        $product_id = intval($_GET['id']);

        $sql = "DELETE FROM categories WHERE id = $product_id";
        $res = mysqli_query($conn, $sql);
        if($res){
            $_SESSION['delete_category'] = "deleted category";
            header("Location:".SITEURL.'view_category.php');
        }else{
            die("Failed delete". mysqli_error($conn));
        }


    }else{
        header("Location:".SITEURL.'view_category.php');
    }
?>