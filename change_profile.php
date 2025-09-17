<?php 
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php"); 

    if(isset($_GET['id'])){
        $profile_id = $_GET['id'];
        $sql = "SELECT * FROM admin WHERE id=$profile_id";
        $res = mysqli_query($conn, $sql);

        if($res && mysqli_num_rows($res) > 0){
            $fetch = mysqli_fetch_assoc($res);
            $id = $fetch['id'];
            $name = $fetch['name'];
            $profile_username = $fetch['username'];
            $role = $fetch['role'];
            $image = $fetch['image'];
        } else {
            header("Location:". SITEURL);
            exit();
        }
    } else {
        // header("Location:".SITEURL);
        // exit();
    }

    // Update logic
    if(isset($_POST['submit'])){
        $fullname = htmlspecialchars($_POST['fullname']);
        $username = htmlspecialchars($_POST['username']);
        $update_role = $_POST['role'];
        $current_image = $_POST['current_image'];

        // Image handling
        if(isset($_FILES['new_image']['name']) && !empty($_FILES['new_image']['name'])){
            $fetched_image = $_FILES['new_image']['name'];
            $ext = strtolower(pathinfo($fetched_image, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png'];

            $image_name = "admin_image_".rand(000,999). time(). '.'. $ext;

            if(!empty($current_image)){
                $file_path = "images/admin/".$current_image;
                if(file_exists($file_path)){
                    unlink($file_path);
                }
            }
            
            if(in_array($ext, $allowed_ext)){
                $img_src = $_FILES['new_image']['tmp_name'];
                $img_destination = "images/admin/".$image_name;
                $img_upload = move_uploaded_file($img_src, $img_destination);
                if(!$img_upload){
                    header("Location:".SITEURL."edit_admin.php");
                    exit();
                }
            }else{
                echo ' <script>
                    Toastify({
                    text: "only png, jpeg and jpg images are allowed ",
                    duration: 5000,
                    progressBar : true,
                    close: true,
                    gravity: "top", // top or bottom
                    position: "right", // left, center or right
                    backgroundColor: "#d3000bff",
                    stopOnFocus: true
                    }).showToast()
                    </script>
                ';
                exit();
            }
        } else {
            $image_name = $current_image;
        }

        $update_admin = "UPDATE admin SET
            name = '$fullname',
            username = '$username',
            role = '$update_role',
            image = '$image_name'
            WHERE id= $profile_id";

        $execute_query = mysqli_query($conn, $update_admin);

        if($execute_query){
            $_SESSION['profile_updates'] = "Profile updated successfully";
            $_SESSION['user_image'] = $image_name;
            $_SESSION['role'] = $update_role;
            header("Location:".SITEURL. "view_admin.php");
            exit();
        } else {
            die("Failed to update: " . mysqli_error($conn));
        }
    }
?>

<div class="container my-4">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-uppercase text-center my-4">My Profile</h2>
        </div>
    </div>
</div>

<div class="container my-4">
    <div class="row">
        <form action="" method="post" enctype="multipart/form-data" style="display: flex; justify-content: space-evenly">
            <div class="col-lg-4">
                <?php if(!empty($image)): ?>
                    <img src="<?php echo SITEURL ?>images/admin/<?php echo $image ?>" class="img-fluid" alt="" style="height: 200px; width: 200px">
                <?php else: ?>
                    <img src="images/user.jpg" class="img-fluid" alt="">
                <?php endif; ?>

                <label class="btn btn-primary mt-2">
                    Change Profile
                    <input type="file" name="new_image" hidden>
                </label>

                <table class="table table-striped table-hover mt-3">
                    <tr><td><b>FULLNAME:</b></td><td class="text-uppercase"><?php echo $name ?></td></tr>
                    <tr><td><b>USERNAME:</b></td><td class="text-uppercase"><?php echo $profile_username ?></td></tr>
                    <tr><td><b>ROLE:</b></td><td class="text-uppercase"><?php echo $role ?></td></tr>
                </table>
            </div>

            <div class="col-lg-6 w-80">
                <div class="mb-3">
                    <label for="fullname" class="form-label"><b>Fullname</b></label>
                    <input type="text" class="form-control shadow-none" id="fullname" autocomplete="off" name="fullname" value="<?php echo $name ?>">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label"><b>Username</b></label>
                    <input type="text" autocomplete="off" class="form-control shadow-none" id="username" name="username" value="<?php echo $profile_username ?>">
                </div>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <div class="mb-3">
                        <label for="inputState" class="form-label">Role</label>
                        <select id="inputState" class="form-select" name="role">
                            <option value="storekeeper" <?php if ($role == 'storekeeper') echo 'selected'; ?>>Storekeeper</option>
                            <option value="supervisor" <?php if ($role == 'supervisor') echo 'selected'; ?>>Supervisor</option>
                            <option value="admin" <?php if ($role == 'admin') echo 'selected'; ?>>Admin</option>
                        </select>
                    </div>
                <?php endif ?>

                <input type="hidden" name="current_image" value="<?php echo $image ?>">
                <button type="submit" name="submit" class="btn btn-primary w-100">Update</button>
            </div>
        </form>
    </div>
</div>

<?php include("partials/footer.php"); ?>
