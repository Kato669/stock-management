<?php 
    include("config/constants.php");
    if(isset($_GET['id'])){
        $id = intval($_GET['id']);

        //subtract this quantity from inventory
        $select = "SELECT * FROM stock_entries WHERE id=$id";
        $execute = mysqli_query($conn, $select);
        $fetch = mysqli_fetch_assoc($execute);
        $pdt_id = $fetch['product_id'];
        $qty = $fetch['quantity'];

        mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty - $qty) WHERE product_id = $pdt_id");
        
        

        //delete the product from stock_entries
        $sql = "DELETE FROM stock_entries WHERE id=$id";
        $res = mysqli_query($conn, $sql);
        if($res){
          
          
            // $delete = "SELECT (";
            $_SESSION['delete_stock'] = 'deleted successfully';
            header("Location:".SITEURL. 'view_stock.php');
        }else{
            die("Failed execution". mysqli_error($conn));
        }
    }else{
        header("Location:".SITEURL. 'view_stock.php');
    }
?>
