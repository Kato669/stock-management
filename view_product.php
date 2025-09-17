<?php 
    include("partials/header.php"); 
    include("partials/sidebar.php");
    if(isset($_SESSION['add_category'])){
        echo '<script>
            Toastify({
                text: "Product added successfully",
                duration: 3000,
                backgroundColor: "#005b06ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['add_category']);
    }
    if(isset($_SESSION['delete_pdt'])){
        echo '<script>
            Toastify({
                text: "Product deleted successfully",
                duration: 3000,
                backgroundColor: "#bd8700ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['delete_pdt']);
    }
?>


<div class="container">
    <div class="row">
        <div class="col-lg-6 mt-3">
            <a href="<?php echo SITEURL ?>add_product.php" class="btn btn-primary text-capitalize">
                add new product
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-12 mt-5">
            <table id="product_table" class="display">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Image</th>
                        <th>Expiry Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sql = "SELECT products.*, categories.name AS category_name FROM products JOIN categories ON products.category_id= categories.id ORDER BY created_at DESC";
                        $res = mysqli_query($conn, $sql);
                        if(!$res){
                            die("Failed execution". mysqli_error($conn));
                        }
                        $row = mysqli_num_rows($res);
                        if($row > 0){
                            $sn = 1;
                            while($fetch = mysqli_fetch_assoc($res)){
                                $id = $fetch['id'];
                                $name = $fetch['name'];
                                $category_name = $fetch['category_name'];
                                $product_unit = $fetch['unit'];
                                $image_name = $fetch['image'];
                                $expiry_date = $fetch['expiry_date'];
                                ?>
                                <tr>
                                    <td><?php echo $sn++ ?></td>
                                    <td><?php echo $name ?></td>
                                    <td><?php echo $category_name ?></td>
                                    <td><?php echo $product_unit ?></td>
                                    <td>
                                        <?php if(!empty($image_name)): ?>
                                            <img src="<?php echo SITEURL ?>images/product/<?php echo $image_name ?>" class="img-fluid" alt="" style="height: 40px; width: 40px;">
                                        <?php else: ?>
                                            <span class="text-capitalize text-danger">No image</span>
                                        <?php endif ?>
                                    </td>
                                    <td><?php echo $expiry_date ?></td>
                                    <td>
                                        <a onclick="return confirm('Do you want to delete the product?')" href="<?php echo SITEURL ?>delete_pdt.php?id=<?php echo $id ?>&image=<?php echo $image_name ?>" class="btn btn-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                        <a href="<?php echo SITEURL ?>edit_product.php?id=<?php echo $id ?>" class="btn btn-primary">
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
    new DataTable('#product_table');
</script>