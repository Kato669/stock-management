<?php
include("partials/header.php");
include("partials/sidebar.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Select product by ID
    $sql = "SELECT * FROM products WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        die("Failed query: " . mysqli_error($conn));
    }

    $fetch = mysqli_fetch_assoc($res);
    $pdt_name = $fetch['name'];
    $unit = $fetch['unit'];
    $expiry = $fetch['expiry_date'];
    $image = $fetch['image'];
    $current_category_id = $fetch['category_id'];
}

$errors = [];

if (isset($_POST['add_pdt'])) {
    $product_name = mysqli_real_escape_string($conn, trim($_POST['product_name']));
    $category = intval($_POST['category']);
    $product_unit = mysqli_real_escape_string($conn, trim($_POST['product_unit']));
    $expiry_date = $_POST['expiry_date'];

    // 🔒 Validation
    if (!preg_match("/^[a-zA-Z ]+$/", $product_name)) {
        $errors[] = "Product name should only contain letters and spaces.";
    }

    if (!preg_match("/^[a-zA-Z ]+$/", $product_unit)) {
        $errors[] = "Product unit should only contain letters and spaces.";
    }

    // 🚫 Check if new name already exists in DB (but not for this same product)
    $check_name = "SELECT * FROM products WHERE name = '$product_name' AND id != $id";
    $check_res = mysqli_query($conn, $check_name);
    if (mysqli_num_rows($check_res) > 0) {
        $errors[] = "Product name already exists. Try another.";
    }

    // 🖼️ Handle image upload if a new image is uploaded
    $new_image = $_FILES['product_image']['name'];
    $upload_dir = "uploads/";
    $upload_image = $image; // Keep current image by default

    if (!empty($new_image)) {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $allowed_exts = ['jpg', 'jpeg', 'png'];

        if (!in_array(strtolower($image_ext), $allowed_exts)) {
            $errors[] = "Only JPG, JPEG, and PNG images are allowed.";
        } else {
            $new_image_name = uniqid() . "." . $image_ext;
            $upload_path = $upload_dir . $new_image_name;

            if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                $errors[] = "Failed to upload image.";
            } else {
                $upload_image = $new_image_name;
            }
        }
    }

    // ✅ Update if no errors
    if (empty($errors)) {
        $update_sql = "UPDATE products SET 
                        name = '$product_name', 
                        category_id = $category,
                        unit = '$product_unit', 
                        expiry_date = '$expiry_date',
                        image = '$upload_image'
                        WHERE id = $id";

        $update_res = mysqli_query($conn, $update_sql);

        if ($update_res) {
            echo "<div class='alert alert-success'>Product updated successfully ✅</div>";
        } else {
            echo "<div class='alert alert-danger'>Update failed 😓: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'><ul>";
        foreach ($errors as $err) {
            echo "<li>$err</li>";
        }
        echo "</ul></div>";
    }
}
?>

<!-- ✨ FORM HTML (same as before with input fields) -->
<div class="container">
    <div class="row">
        <div class="col-lg-6 m-5 p-5 shadow rounded">
            <form action="" method="POST" enctype="multipart/form-data">
                <!-- Product Name -->
                <div class="mb-3">
                    <label for="product_name" class="form-label fw-bold">Enter product name</label>
                    <input type="text" class="form-control" id="product_name" name="product_name"
                        value="<?php echo htmlspecialchars($pdt_name); ?>">
                </div>

                <!-- Product Category -->
                <div class="mb-3">
                    <label for="inputState" class="form-label">Category</label>
                    <select id="inputState" class="form-select" name="category">
                        <?php 
                        $select_ctgry = "SELECT * FROM categories";
                        $execute = mysqli_query($conn, $select_ctgry);
                        while ($getCtgry = mysqli_fetch_assoc($execute)) {
                            $ctgry_id = $getCtgry['id'];
                            $ctgry_name = $getCtgry['name'];
                            $selected = ($ctgry_id == $current_category_id) ? 'selected' : '';
                            echo "<option value='$ctgry_id' $selected>$ctgry_name</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Product Unit -->
                <div class="mb-3">
                    <label for="product_unit" class="form-label fw-bold">Enter product unit</label>
                    <input type="text" name="product_unit" class="form-control" id="product_unit"
                        value="<?php echo htmlspecialchars($unit); ?>">
                </div>

                <!-- Current Image -->
                <div class="mb-3">
                    <label class="form-label fw-bold" style="display: block;">Current image</label>
                    <?php if (!empty($image)): ?>
                        <img src="uploads/<?php echo $image; ?>" alt="Product Image" style="height: 100px; width: 100px;">
                    <?php else: ?>
                        <span class="text-danger fw-bold">No image</span>
                    <?php endif ?>
                </div>

                <!-- Upload New Image -->
                <div class="mb-3">
                    <label for="product_image" class="form-label fw-bold">Upload Product Image</label>
                    <input type="file" name="product_image" class="form-control" id="product_image">
                </div>

                <!-- Expiry Date -->
                <div class="mb-3">
                    <label for="expiry_date" class="form-label fw-bold">Enter product expiry date</label>
                    <input type="date" name="expiry_date" class="form-control" id="expiry_date" value="<?php echo $expiry; ?>">
                </div>

                <!-- Submit Button -->
                <button type="submit" name="add_pdt" class="btn btn-primary text-uppercase">
                    update product <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("partials/footer.php"); ?>
