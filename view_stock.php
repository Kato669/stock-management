<?php include("partials/header.php") ?>
<?php include("partials/sidebar.php") ?>

<?php
    if(isset($_SESSION['new_stock'])){
        echo '<script>
            Toastify({
                text: "stock added successfully",
                duration: 3000,
                backgroundColor: "#00590aff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['new_stock']);
    }
    if(isset($_SESSION['delete_stock'])){
        echo '<script>
            Toastify({
                text: "stock deleted successfully",
                duration: 3000,
                backgroundColor: "#e4e804ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['delete_stock']);
    }
    if(isset($_SESSION['edit_stock'])){
        echo '<script>
            Toastify({
                text: "stock updated successfully",
                duration: 3000,
                backgroundColor: "#00600eff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['edit_stock']);
    }

?>
<div class="container">
    <div class="row">
        <div class="col-lg-6 my-4">
            <a href="<?php echo SITEURL ?>new_stock.php" class="btn btn-secondary text-capitalize">add new stock</a>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 my-5">
            <table id="view_stock" class="display">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Entry Date</th>
                        <th>Added By</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sql = "SELECT stock_entries.*, products.name AS product_name, products.unit AS product_unit FROM stock_entries JOIN products ON stock_entries.product_id = products.id";
                        $res = mysqli_query($conn, $sql);
                        if(!$res){
                            die("Failed query". mysqli_error($conn));
                        }
                        $row = mysqli_num_rows($res);
                        if($row > 0){
                            $sn= 1;
                            while($fetch = mysqli_fetch_assoc($res)){
                                $stock_id = $fetch['id'];
                                ?>
                                <tr>
                                    <td><?php echo $sn++ ?></td>
                                    <td><?php echo $fetch['product_name']?></td>
                                    <td><?php echo $fetch['quantity']. ' '.$fetch['product_unit']?></td>
                                    <td><?php echo $fetch['entry_date']?></td>
                                    <td><?php echo $fetch['added_by']?></td>
                                    <!-- remarks start -->
                                    <td>
                                        <?php 
                                        if(!empty($fetch['remarks'])){
                                            echo $fetch['remarks'];
                                        }else{
                                            echo "No remarks";
                                        }
                                        ?>
                                   
                                    </td>
                                    <!-- remarks end -->
                                    <td>
                                        <a onclick="return confirm('Do you want to delete stock?')" href="<?php echo SITEURL ?>delete_stock.php?id=<?php echo $stock_id ?>" class="btn btn-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="<?php echo SITEURL?>edit_stock.php?id=<?php echo $stock_id ?>" class="btn btn-primary">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                    ?>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php include("partials/footer.php") ?>
<script>
    new DataTable('#view_stock');
</script>