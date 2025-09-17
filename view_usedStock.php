<?php 
    ob_start();
    include("partials/header.php"); 
    include("partials/sidebar.php");

    if(isset($_SESSION['delete_usedStock'])){
        echo '<script>
            Toastify({
                text: "deleted successfully",
                duration: 3000,
                backgroundColor: "#008c41ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['delete_usedStock']);
    }
    if(isset($_SESSION['updated_used'])){
        echo '<script>
            Toastify({
                text: "updated successfully",
                duration: 3000,
                backgroundColor: "#118100ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['updated_used']);
    }
?>
<div class="container">
    <div class="row">
        <div class="col-lg-6 mt-3">
            <a href="<?php echo SITEURL ?>used_stock.php" class="btn btn-secondary text-capitalize">
                used product
            </a>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-12 my-5">
            <table id="view_usedStock" class="display">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Product</th>
                        <th>Quantity Used</th>
                        <th>Usage Date</th>
                        <th>Used By</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $select_used_stock = "SELECT usage_logs.*, products.name AS products_name FROM usage_logs JOIN products ON usage_logs.product_id = products.id";
                        $execute_used_stock = mysqli_query($conn, $select_used_stock);
                        if(!$execute_used_stock){
                            die("Failed execution". mysqli_error($conn));
                        }
                        $count_used_stock = mysqli_num_rows($execute_used_stock);
                        if($count_used_stock > 0){
                            $sn=1;
                            while($fetch_used_stock = mysqli_fetch_assoc($execute_used_stock)){
                                $used_id = $fetch_used_stock['id'];
                                $product_used_name = $fetch_used_stock['products_name'];
                                $quantity_used = $fetch_used_stock['quantity_used'];
                                $usage_date = $fetch_used_stock['usage_date'];
                                $used_by = $fetch_used_stock['used_by'];
                                $remarks = $fetch_used_stock['remarks'];
                                ?>
                                <tr>
                                    <td><?php echo $sn++ ?></td>
                                    <td><?php echo $product_used_name ?></td>
                                    <td><?php echo $quantity_used ?></td>
                                    <td><?php echo $usage_date ?></td>
                                    <td><?php echo $used_by ?></td>
                                    <td>
                                        <?php if(!empty($remarks)): ?>
                                            <?php echo $remarks ?>
                                            <?php else: ?>
                                                <span style="color: red;">No remark</span>
                                        <?php endif ?>
                                    </td>
                                    <td>
                                        <a onclick="return confirm('Do you wanna delete?')" href="<?php echo SITEURL ?>delete_usedStock.php?id=<?php echo $used_id ?>" class="btn btn-danger">
                                            <i class="fa-solid fa-trash" ></i>
                                        </a>
                                        <a href="<?php echo SITEURL ?>update_usedStock.php?id=<?php echo $used_id ?>" class="btn btn-primary">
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
    new DataTable('#view_usedStock');
</script>