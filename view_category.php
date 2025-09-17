<?php include("partials/header.php") ?>
<?php include("partials/sidebar.php") ?>

<?php 
    if(isset($_SESSION['add_category'])){
        echo '<script>
            Toastify({
                text: "category added successfully",
                duration: 3000,
                backgroundColor: "#1a5700ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['add_category']);
    }
    if(isset($_SESSION['delete_category'])){
        echo '<script>
            Toastify({
                text: "category deleted successfully",
                duration: 3000,
                backgroundColor: "#670000ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['delete_category']);
    }
    if(isset($_SESSION['update_category'])){
        echo '<script>
            Toastify({
                text: "category updated successfully",
                duration: 3000,
                backgroundColor: "#004204ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['update_category']);
    }
?>
<!-- add category button starts -->
 <div class="container mx-2">
    <div class="row">
        <div class="col-lg-4 mt-5">
            <a href="<?php echo SITEURL ?>add_category.php" class="btn btn-primary text-uppercase">add category</a>
        </div>
    </div>
 </div>
<!-- add category button ends -->
<div class="container my-5 mx-2">
    <div class="row">
        <div class="col-lg-12 mx-2">
            <table id="view_category" class="display table-hover table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- select data from categories -->
                    <?php 
                        $sql = "SELECT * FROM categories";
                        $res = mysqli_query($conn, $sql);
                        if(!$res){
                            die("Failed execution" . mysqli_error($conn));
                        }

                        $rows = mysqli_num_rows($res);
                        if($rows > 0){
                            $sn = 1;
                            while($fetch = mysqli_fetch_assoc($res)){
                                $product_id = $fetch['id'];
                                $product = $fetch['name'];
                                ?>
                                <tr>
                                    <td><?php echo $sn++ ?></td>
                                    <td><?php echo $product ?></td>
                                    <td>
                                        <a href="<?php echo SITEURL ?>delete_category.php?id=<?php echo $product_id ?>" onclick="return confirm('Do you want to delete?')" class="btn btn-danger">Delete</a>

                                        <a href="<?php echo SITEURL ?>update_category.php?id=<?php echo $product_id ?>" class="btn btn-primary">Edit</a>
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
    new DataTable('#view_category');
</script>