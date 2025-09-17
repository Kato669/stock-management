<?php include("partials/header.php") ?>
<?php include("partials/sidebar.php") ?>
<div class="container">
    <div class="row">
        <div class="col-lg-12 my-3 mx-1">
            <table id="view_category" class="display">
            <thead>
                <tr>
                    <th>Sn</th>
                    <th>products name</th>
                    <th>Units</th>
                    <th>quantity remained</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php 
                $sql = "SELECT inventory.*, products.name AS product_name, products.unit AS unit FROM inventory JOIN products ON inventory.product_id = products.id";
                $res = mysqli_query($conn, $sql);
                if(!$res){
                    die("failed execution". mysqli_error($conn));
                }
                $rows = mysqli_num_rows($res);
                if($rows > 0){
                    $sn = 1;
                    while($fetch = mysqli_fetch_assoc($res)){
                        ?>
                        <tr>
                            <td><?php echo $sn++ ?></td>
                            <td><?php echo $fetch['product_name'] ?></td>
                            <td><?php echo $fetch['unit'] ?></td>
                            <td><?php echo $fetch['available_qty'] ?></td>
                            <!--  -->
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
    new DataTable('#view_category');
</script>