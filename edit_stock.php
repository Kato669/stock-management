<?php 
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php");

    if(isset($_GET['id'])){
        $stock_id = intval($_GET['id']);

        $select_items = "SELECT * FROM stock_entries WHERE id=$stock_id";
        $execute_stock = mysqli_query($conn, $select_items);
        if(!$execute_stock){
            die("Failed execution:".mysqli_error($conn));
        }

        $fetch_stock = mysqli_fetch_assoc($execute_stock);
        $fetched_stock_id = $fetch_stock['product_id'];
        $stock_qty = $fetch_stock['quantity'];
    }else{
        header("Location:".SITEURL.'view_stock.php');
    }

    //updating stock
    if(isset($_POST['edit_stock'])){
        $stock_name = $_POST['product_name'];
        $quantity = mysqli_real_escape_string($conn, htmlspecialchars($_POST['quantity']));
        $entry_date = $_POST['entry_date'];
        $remarks = mysqli_real_escape_string($conn, htmlspecialchars($_POST['remarks']));

        $sql = "UPDATE stock_entries SET
            product_id = $stock_name,
            quantity = $quantity,
            entry_date = '$entry_date',
            remarks = '$remarks'
            WHERE id=$stock_id
        ";
        $res = mysqli_query($conn, $sql);
        if($res){
            //update_inventory
            if($fetched_stock_id != $stock_name){
                mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty - $stock_qty) WHERE product_id=$fetched_stock_id");
            
                $check = mysqli_query($conn, "SELECT available_qty FROM inventory WHERE product_id=$stock_name");
                if(mysqli_num_rows($check) > 0){
                    mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty+$quantity) WHERE product_id=$stock_name");
                }else{
                    mysqli_query($conn, "INSERT into inventory set product_id=$stock_name, available_qty = $quantity");
                }
            }else{
                $balance = $quantity- $stock_qty;
                mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty + $balance) WHERE product_id=$stock_name");
            }

            // mysqli_query($conn, "UPDATE inventory SET available_qty = (available_qty + $quantity) WHERE product_id=$stock_name");
            $_SESSION['edit_stock'] = "Stock edited successfully";
            header("Location:".SITEURL.'view_stock.php');
        }else{
            die("Failed execution". mysqli_error($conn));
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
                        <?php 
                            $select_pdt = "SELECT * FROM products";
                            $execute_pdt = mysqli_query($conn, $select_pdt);
                            if(!$execute_pdt){
                                die("failed execution". mysqli_error($conn));
                            }
                           while( $fetch_spdt = mysqli_fetch_assoc($execute_pdt)){
                                $pdt_id = $fetch_spdt['id'];
                                $pdt_name = $fetch_spdt['name'];
                                $selected = ($pdt_id == $fetched_stock_id) ? 'selected' : "";
                                    echo "<option value='$pdt_id' $selected>$pdt_name</option>";
                           }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" autocomplete="off" class="form-control shadow-none" id="quantity" name="quantity" value="<?php echo $fetch_stock['quantity'] ?>">
                </div>
                <div class="mb-3">
                    <label for="entry_date" class="form-label">Entry Date</label>
                    <input type="date" autocomplete="off" class="form-control shadow-none" id="entry_date" name="entry_date" required >
                </div>
               
                <div class="mb-3">
                    <label for="floatingTextarea" form="form-label" style="display: block;">Remarks</label>
                    <textarea class="form-control shadow-none" name="remarks" id=""><?php echo $fetch_stock['remarks'] ?></textarea>
                </div>
                <button type="submit" name="edit_stock" class="btn btn-primary text-uppercase">
                    update stock
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>


<?php include("partials/footer.php") ?>