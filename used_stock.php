<?php 
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php");

    if(isset($_POST['add_pdt'])){
        $product_name = $_POST['product_name'];
        $quantity = mysqli_real_escape_string($conn, htmlspecialchars($_POST['quantity']));
        $entry_date = $_POST['entry_date'];
        $added_by = $_POST['added_by'];
        $remarks = mysqli_real_escape_string($conn, htmlspecialchars($_POST['remarks']));

        if(!empty($product_name) && !empty($quantity)){
            //select from inventory
            $select_inventory = "SELECT * FROM inventory WHERE product_id=$product_name";
            $execute_inventory = mysqli_query($conn, $select_inventory);
            $fetch_inventory = mysqli_fetch_assoc($execute_inventory);
            $available_qty = $fetch_inventory['available_qty'];
            if($quantity <= $available_qty){
                $insert_data = "INSERT into usage_logs SET
                    product_id = $product_name,
                    quantity_used = $quantity,
                    usage_date = '$entry_date',
                    used_by = '$added_by',
                    remarks = '$remarks'
                ";
                $execute_data = mysqli_query($conn, $insert_data);
                if($execute_data){
                    mysqli_query($conn, "UPDATE inventory SET available_qty=(available_qty-$quantity) WHERE product_id=$product_name");
                    $_SESSION['new_stock'] = "stock added successfully";
                    header("Location:".SITEURL."view_usedStock.php");
                }else{
                    die("Failed execution". mysqli_error($conn));
                }
            }else{
                echo '<script>
                Toastify({
                        text: "used quantity can not be greater than available qty",
                        duration: 3000,
                        backgroundColor: "#e4dc42ff",
                        position: "right",
                        gravity: "top",
                        close: true
                    }).showToast();
                </script>';
            }

        }

        

        
    }
?>

<div class="container">
    <div class="row">
        <div class="col-lg-6 m-5 p-5 shadow rounded ">
            <form action="" method="POST" enctype="multipart/form-data">

                <!-- product name -->
                <div class="mb-3">
                    <label for="select_pdt" class="form-label">Product Name</label>
                    <select id="select_pdt" class="form-select" name="product_name">
                         <option value="0" selected disabled>select</option>
                        <?php 
                            $pdt_select = "select * from products";
                            $pdt_execute = mysqli_query($conn, $pdt_select);
                            if(!$pdt_execute){
                                die("Failed execution". mysqli_error($conn));
                            }
                            $pdt_count = mysqli_num_rows($pdt_execute);
                            if($pdt_count > 0){
                                while($fetch_pdt = mysqli_fetch_assoc($pdt_execute)){
                                    $pdt_id = $fetch_pdt['id'];
                                    $pdt_name = $fetch_pdt['name'];
                                    ?>
                                   
                                    <option value="<?php echo $pdt_id ?>" ><?php echo $pdt_name ?></option>
                                    <?php
                                }
                            }
                        ?>
                        
                        <!-- <option value="supervisor">Supervisor</option>
                        <option value="admin">Admin</option> -->
                    </select>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity Used</label>
                    <input type="number" autocomplete="off" class="form-control shadow-none" id="quantity" name="quantity" required placeholder="Enter quantity">
                </div>
                <div class="mb-3">
                    <label for="entry_date" class="form-label">Usage Date</label>
                    <input type="date" autocomplete="off" class="form-control shadow-none" id="entry_date" name="entry_date" required >
                </div>
                <div class="mb-3">
                    <label for="userInput" class="form-label">Used By</label>
                    <select id="userInput" class="form-select" name="added_by">
                         <option value="0" selected disabled>select</option>
                        <?php 
                            $User = "SELECT * FROM stock_user";
                            $executeUser = mysqli_query($conn, $User);
                            if(!$executeUser){
                                die("Failed execution". mysqli_error($conn));
                            }
                            $row = mysqli_num_rows($executeUser);
                            if($row > 0){
                                while($fetch = mysqli_fetch_assoc($executeUser)){
                                    $user_id = $fetch['id'];
                                    $user_role = $fetch['user_name'];
                                    ?>
                                    <!-- <option value="0" selected disabled>select</option> -->
                                    <option value="<?php echo $user_role ?>" ><?php echo $user_role ?></option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="floatingTextarea" form="form-label" style="display: block;">Remarks</label>
                    <textarea class="form-control shadow-none" name="remarks" placeholder="Enter remarks" id=""></textarea>
                </div>
                <button type="submit" name="add_pdt" class="btn btn-primary text-uppercase">
                    used entry
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>
<?php include("partials/footer.php") ?>