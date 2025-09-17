
<?php 
    ob_start();
    include('partials/header.php');
    if($_SESSION['role'] !== 'admin'){
        header("Location: " . SITEURL);
        exit();
    }
?>
<?php include('partials/sidebar.php'); 
?>
<?php
$errors = [];

if (isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    $raw_password = $_POST['password'];
    //upload image
    if(isset($_FILES['profile']['name']) && !empty($_FILES['profile']['name'])){
        $img_name = $_FILES['profile']['name'];
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $image_name = "admin_image_".rand(000,999). time(). '.'. $ext;
        $image_src = $_FILES['profile']['tmp_name'];
        $image_destination = "images/admin/".$image_name ;
        //upload image
        $upload = move_uploaded_file($image_src, $image_destination);
        if(!$upload){
            header("Location: ".SITEURL. "view_admin.php");
            exit();
        }
    }else{
        $image_name = "";
    }

    // Validate names strictly
    if (preg_match("/^[a-zA-Z ]+$/", $fullname) && preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        
        // Password checks
        if (
            strlen($raw_password) >= 6 &&
            preg_match("/[a-zA-Z]/", $raw_password) &&
            preg_match("/\d/", $raw_password) &&
            preg_match("/[^a-zA-Z0-9]/", $raw_password)
        ) {
            $password = md5($raw_password);
            //get username 
            $check_query = "SELECT * FROM admin WHERE username = '$username'";
            $check_result = mysqli_query($conn, $check_query);
            $row_count = mysqli_num_rows($check_result);
            if($row_count > 0){
                echo '<script>
                    Toastify({
                        text: "Username already exists",
                        duration: 3000,
                        backgroundColor: "#e74c3c",
                        position: "right",
                        gravity: "top",
                        close: true
                    }).showToast();
                </script>';
            }else{
                $sql = "INSERT INTO admin SET
                    name = '$fullname',
                    username = '$username',
                    password = '$password',
                    role = '$role',
                    image = '$image_name'
                ";

                $res = mysqli_query($conn, $sql);
                if ($res) {
                    $_SESSION['admin_added'] = "Admin added successfully";
                    header("location:" . SITEURL . 'view_admin.php');
                    
                } else {
                die("Failed query: " . mysqli_error($conn));
                }
            }
        } else {
            echo '<script>
                Toastify({
                    text: "Password must be at least 6 characters and include a letter, number, and symbol.",
                    duration: 3000,
                    backgroundColor: "#e74c3c",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
        }
    } else {
        echo '<script>
            Toastify({
                text: "Full name and username must only contain valid characters.",
                duration: 3000,
                backgroundColor: "#e74c3c",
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
        <div class="col-lg-6 m-5 border shadow rounded p-4">
            <h2 class="text-capitalize py-3">add admin</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Enter Fullname</label>
                    <input type="text" class="form-control shadow-none" id="fullname" autocomplete="off" name="fullname" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Enter Username</label>
                    <input type="text" autocomplete="off" class="form-control shadow-none" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Enter Password</label>
                    <input type="password" autocomplete="off" class="form-control shadow-none" id="password" name="password" required>
                </div>
                <div class="form-check">
                    <input class="form-check-input shadow-none" type="checkbox" value="" id="checked">
                    <label class="form-check-label" for="checked">
                        Show Password
                    </label>
                </div>
                <div class="mb-3">
                    <label for="inputState" class="form-label">Role</label>
                    <select id="inputState" class="form-select" name="role">
                        <option value="storekeeper" selected>Storekeeper</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="profile" class="form-label">Upload Admin Image</label>
                    <input type="file" class="form-control" name="profile" id="profile">
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Add Admin</button>
            </form>
        </div>
    </div>
</div>
<?php include('partials/footer.php'); ?>
<script>
    let checked = document.getElementById('checked');
    let password = document.getElementById('password');
    checked.addEventListener('click', ()=>{
        if(checked.checked){
            password.type = "text";
        }else{
            password.type = "password";
        }
    })
</script>


