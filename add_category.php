<?php 
ob_start();
include("partials/header.php");
include("partials/sidebar.php"); 

if (isset($_POST['submit'])) {
    // Sanitize and normalize input
    $product_name = strtolower(trim(mysqli_real_escape_string($conn, htmlspecialchars($_POST['product_name']))));
    $onlyString = preg_match("/^[a-zA-Z ]+$/", $product_name);

    if (empty($product_name)) {
        echo '<script>
            Toastify({
                text: "Product category cannot be empty",
                duration: 3000,
                backgroundColor: "#e74c3c",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
    } elseif (!$onlyString) {
        echo '<script>
            Toastify({
                text: "Product category can only contain letters",
                duration: 3000,
                backgroundColor: "#e74c3c",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
    } else {
        // Check whether the category already exists
        $select_pdt = "SELECT * FROM categories WHERE name = '$product_name'";
        $execute_pdt = mysqli_query($conn, $select_pdt);

        if (!$execute_pdt) {
            die("Failed execution on category: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($execute_pdt) > 0) {
            echo '<script>
                Toastify({
                    text: "Product category already exists",
                    duration: 3000,
                    backgroundColor: "#f39c12",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
        } else {
            $sql = "INSERT INTO categories (name) VALUES ('$product_name')";
            $res = mysqli_query($conn, $sql);

            if ($res) {
                $_SESSION['add_category'] = "Category added successfully";
                header("Location: " . SITEURL . 'view_category.php');
                exit(); // Always exit after redirect
            } else {
                die("Failed to insert category: " . mysqli_error($conn));
            }
        }
    }
}
?>

<div class="container">
    <div class="row">
        <div class="col-lg-6 m-5 p-5 rounded shadow">
            <form action="" method="POST">
                <div class="form-text mb-3">
                    Enter product type like vegetables (e.g., tomatoes), legumes (e.g., beans), cereals (e.g., rice or maize flour), fruits (e.g., avocado), animal products (e.g., beef), cooking ingredients (e.g., salt or sugar), bakery/snacks (e.g., mandazi), cleaning & sanitation (e.g., soap), kitchenware/utensils (e.g., plates), packaging & storage (e.g., sacks).
                </div>
                <div class="mb-3">
                    <label for="product_type" class="form-label text-capitalize"><b>Enter product type</b></label>
                    <input type="text" name="product_name" class="form-control shadow-none" id="product_type" placeholder="Vegetables, cereals, legumes..." autocomplete="off">
                </div>
                <button type="submit" class="btn btn-primary my-2 text-capitalize" name="submit">Add Category</button>
            </form>
        </div>
    </div>
</div>

<?php include("partials/footer.php"); ?>
