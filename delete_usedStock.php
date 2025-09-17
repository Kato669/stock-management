<?php 
    include("config/constants.php");
    if(isset($_GET['id'])){
        $used_id = intval($_GET['id']);

        $select_inventory = mysqli_query($conn, "SELECT * FROM usage_logs WHERE id=$used_id");
        $fetch_pdt = mysqli_fetch_assoc($select_inventory);
        $qty_id = intval($fetch_pdt['product_id']);
        $qty_used = $fetch_pdt['quantity_used'];
        mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty + $qty_used) WHERE product_id=$qty_id");

        $sql = "DELETE FROM usage_logs WHERE id=$used_id";
        $res = mysqli_query($conn, $sql);

        
        if($res){
            $_SESSION['delete_usedStock'] = "pdt deleted";
            header("Location:".SITEURL."view_usedStock.php");
        }
    }else{
        header("Location:".SITEURL."view_usedStock.php");
    }


?>