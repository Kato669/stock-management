<?php 
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php");

    if(isset($_GET['id'])){
        $product_id = intval($_GET['id']);
        $sql = "SELECT * FROM categories WHERE id=$product_id";
        $res = mysqli_query($conn, $sql);
        if(!$res){
            die("failed execution". mysqli_error($conn));
        }
        $row = mysqli_num_rows($res);
        if($row > 0){
            $fetch = mysqli_fetch_assoc($res);
        }else{
            header("Location:".SITEURL.'view_category.php');
        }
    }

    if(isset($_POST['submit'])){
        $product_name = strtolower(mysqli_real_escape_string($conn, htmlspecialchars($_POST['product_name'])));

        $OnlyStrng = preg_match("/^[a-zA-Z] +$/", $product_name);
        $slect = "SELECT * FROM categories WHERE name='$product_name'";
        $execute = mysqli_query($conn, $slect);
        if($execute && !empty($product_name) && mysqli_num_rows($execute) ==0 ) {
            $update = "UPDATE categories SET
                name = '$product_name'
                WHERE
                id=$product_id;
            ";
            $execute_update = mysqli_query($conn, $update);
            if($execute_update){
                $_SESSION['update_category'] = "product category updated successfully";
                header("Location:".SITEURL.'view_category.php');

            }else{
                die("Failed execution". mysqli_error($conn));
            }
        }else{
            echo '<script>
                Toastify({
                    text: "product category already exist",
                    duration: 3000,
                    backgroundColor: "#670000ff",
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
        <div class="col-lg-6 m-5 p-5 rounded shadow">
            <h5 class="text-uppercase py-3">update category</h5>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="text" name="product_name" class="form-control shadow-none" id="product_type" value="<?php echo $fetch['name'] ?>" >
                </div>
                <button type="submit" class="btn btn-primary my-2 text-capitalize" name="submit">update Category</button>
            </form>
        </div>
    </div>
</div>






<?php include("partials/footer.php") ?>