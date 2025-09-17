<?php
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php");

    if (isset($_POST['add_pdt'])) {
        $product_name = strtolower(mysqli_real_escape_string($conn, htmlspecialchars($_POST['product_name'])));
        $category = intval($_POST['category']);
        $product_unit = strtolower(mysqli_real_escape_string($conn, htmlspecialchars($_POST['product_unit'])));
        $expiry_date = $_POST['expiry_date'];

        // Allow only letters for product_name and unit
        $pdtallowTxt = preg_match("/^[a-zA-Z ]+$/", $product_name);

        // Image upload
        $image_name = ""; // Default empty in case no image
        if (isset($_FILES['product_image']['name']) && $_FILES['product_image']['name'] !== "") {
            $imgName = $_FILES['product_image']['name'];
            $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));
            $allowedExt = ['jpg', 'jpeg', 'png'];
            if (in_array($ext, $allowedExt)) {
                $image_name = "product_image_" . rand(100, 999) . time() . '.' . $ext;
                $image_src = $_FILES['product_image']['tmp_name'];
                $image_destination = "images/product/" . $image_name;

                move_uploaded_file($image_src, $image_destination);
            } else {
                echo '<script>
                    Toastify({
                        text: "Invalid image format. Only jpg, jpeg, png allowed.",
                        duration: 3000,
                        backgroundColor: "#e74c3c",
                        gravity: "top",
                        position: "right",
                        close: true
                    }).showToast();
                </script>';
                exit();
            }
        }

        // Check if product already exists
        $getPdt = "SELECT * FROM products WHERE name='$product_name'";
        $executegetPdt = mysqli_query($conn, $getPdt);
        if (!$executegetPdt) {
            die("Failed execution: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($executegetPdt) > 0) {
            echo '<script>
                Toastify({
                    text: "Product already exists",
                    duration: 3000,
                    backgroundColor: "#e74c3c",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
        } else {
            if ($pdtallowTxt) {
                $sql = "INSERT INTO products SET
                    name = '$product_name',
                    category_id = $category,
                    unit = '$product_unit',
                    expiry_date = '$expiry_date',
                    image = '$image_name'";

                $res = mysqli_query($conn, $sql);
                if ($res) {
                    $_SESSION['product_added'] = "Product added successfully";
                    header("Location: " . SITEURL . 'view_product.php');
                    exit();
                } else {
                    die("Failed to insert product: " . mysqli_error($conn));
                }
            } else {
                echo '<script>
                    Toastify({
                        text: "Product name and unit can contain only letters",
                        duration: 3000,
                        backgroundColor: "#e74c3c",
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
                    <label for="product_name" class="form-label text-capitalize fw-bold">Enter product name</label>
                    <input type="text" class="form-control shadow-none" id="product_name" name="product_name" placeholder="bread, beans, rice ....." required>
                </div>
                <!-- product category -->
                <div class="mb-3">
                    <label for="inputState" class="form-label">product category</label>
                    <select id="inputState" class="form-select" name="category">
                        <option value="storekeeper" selected>Choose</option>
                        <!-- <option value="supervisor">Supervisor</option> -->
                        <!-- select from database -->
                        <?php 
                            $select_ctgry = "SELECT * FROM categories";
                            $execute_ctgry = mysqli_query($conn, $select_ctgry);
                            if(!$execute_ctgry){
                                die("Failed execution". mysqli_error($conn));
                            }
                            $row = mysqli_num_rows($execute_ctgry);
                            if($row >0){
                                while($fetch = mysqli_fetch_assoc($execute_ctgry)){
                                    $category_id = $fetch['id'];
                                    $category_name = $fetch['name'];
                                    ?>
                                    <option value="<?php echo $category_id ?>"><?php echo $category_name ?></option>
                                    <?php
                                }
                            }else{
                                echo '<option value="0">No category</option>';
                            }
                        ?>
                    </select>
                </div>
                <!-- product unit -->
                <div class="mb-3">
                    <label for="product_unit" class="form-label text-capitalize fw-bold">Enter product unit</label>
                    <input type="text" name="product_unit" class="form-control shadow-none" id="product_unit" placeholder="kg, litres, sack, box..." >
                </div>
                <!-- product image -->
                <div class="mb-3">
                    <label for="product_image" class="form-label text-capitalize fw-bold">Upload Product Image</label>
                    <input type="file" name="product_image" class="form-control shadow-none" id="product_image">
                </div>
                <!-- product expiry date -->
                <div class="mb-3">
                    <label for="expiry_date" class="form-label text-capitalize fw-bold">Enter product expiry date</label>
                    <input type="date" name="expiry_date" class="form-control shadow-none" id="expiry_date">
                </div>
                <!-- submit button -->
                <button type="submit" name="add_pdt" class="btn btn-primary text-uppercase">
                    add product
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("partials/footer.php"); ?>