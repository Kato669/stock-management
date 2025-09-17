<?php 
    ob_start();
    include("partials/header.php"); 
    include("partials/sidebar.php");

    if(isset($_GET['id'])){
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM usage_logs WHERE id=$id";
        $res = mysqli_query($conn, $sql);
        if(!$res){
            die("failed execution". mysqli_error($conn));
        }
        $fetch = mysqli_fetch_assoc($res);
        $fetched_id = $fetch['product_id'];
        $qty_before = $fetch['quantity_used'];

        //update database   
        // if(isset($_POST['add_pdt']))

    }else{
        header("Location:".SITEURL."view_usedStock.php");
    }
    if(isset($_POST['add_pdt'])){
        $pdt_name = mysqli_real_escape_string($conn, htmlspecialchars($_POST['product_name']));
        $qty_used = mysqli_real_escape_string($conn, htmlspecialchars($_POST['quantity']));
        $usage_date = mysqli_real_escape_string($conn, htmlspecialchars($_POST['entry_date']));
        $added_by = $_POST['added_by'];
        $remarks = mysqli_real_escape_string($conn, htmlspecialchars($_POST['remarks']));

        //check whether the updated value isnt greater than the one available in the inventory table
        //select from inventory
        $select_inventory = "SELECT * FROM inventory WHERE product_id=$pdt_name";
        $execute_inventory = mysqli_query($conn, $select_inventory);
        $fetch_inventory = mysqli_fetch_assoc($execute_inventory);
        $available_qty = $fetch_inventory['available_qty'];
        if($qty_used <= $available_qty){
            $update = "UPDATE usage_logs SET
                product_id = $pdt_name,
                quantity_used = $qty_used,
                usage_date = '$usage_date',
                used_by = '$added_by',
                remarks = '$remarks'
                WHERE id=$id
            ";
            $execute = mysqli_query($conn, $update);
            if ($execute) {
                // Begin transaction for safety
                mysqli_begin_transaction($conn);

                try {
                    if ($fetched_id != $pdt_name) {
                        // Restore old product stock
                        mysqli_query($conn, "UPDATE inventory SET available_qty = available_qty + $qty_before WHERE product_id = $fetched_id");

                        // Deduct from new product stock
                        mysqli_query($conn, "UPDATE inventory SET available_qty = available_qty - $qty_used WHERE product_id = $pdt_name");
                    } else {
                        // Adjust stock for the same product
                        $balance = $qty_used - $qty_before; // positive = subtract, negative = add
                        mysqli_query($conn, "UPDATE inventory SET available_qty = available_qty - $balance WHERE product_id = $pdt_name");
                    }

                    mysqli_commit($conn);
                    $_SESSION['updated_used'] = "updated stock";
                    header("Location:" . SITEURL . "view_usedStock.php");
                    exit;
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    die("Error updating inventory: " . $e->getMessage());
                }
            }

        }else{
            echo '<script>
                Toastify({
                    text: "stock in the store is not enough",
                    duration: 3000,
                    backgroundColor: "#d8d519ff",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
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
                                    $selected = $pdt_id==$fetched_id ? "selected":"";
                                    echo " <option value='$pdt_id' $selected >$pdt_name</option>";
                                }
                            }
                        ?>
                        
                        <!-- <option value="supervisor">Supervisor</option>
                        <option value="admin">Admin</option> -->
                    </select>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity Used</label>
                    <input type="number" autocomplete="off" class="form-control shadow-none" id="quantity" name="quantity" value="<?php echo $fetch['quantity_used'] ?>" >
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
                                while($fetch1 = mysqli_fetch_assoc($executeUser)){
                                    $user_id = $fetch1['id'];
                                    $user_role = $fetch1['user_name'];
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
                    <textarea class="form-control shadow-none" name="remarks">
                        <?php if(!empty($fetch['remarks'])):?>
                            <?php echo $fetch['remarks'] ?>
                            <?php else: ?>
                                <?php echo "" ?>
                        <?php endif ?>
                    </textarea>
                </div>
                <button type="submit" name="add_pdt" class="btn btn-primary text-uppercase">
                    update entry
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("partials/footer.php") ?>