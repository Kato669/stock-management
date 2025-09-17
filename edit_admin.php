
<?php 
    ob_start();
    include("partials/header.php");
    if($_SESSION['role'] !== 'admin'){
        header("Location: " . SITEURL);
        exit();
    }
?>
<?php include("partials/sidebar.php") ?>
<?php
    if(isset($_GET['id'])){
        $admin_id = $_GET['id'];
        $sql = "select * from admin where id=$admin_id";
        $res = mysqli_query($conn, $sql);
        if($res){
            $fetch = mysqli_fetch_assoc($res);
            $id = $fetch['id'];
        }else{
            die("Failed query". mysqli_error($conn));
        }
    }else{
        header("Location:".SITEURL. "view_admin.php");
    }

    //updating user
    if(isset($_POST['submit'])){
        //fetch data from the table
        $fullname = mysqli_real_escape_string($conn, $_POST['name']);
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $role = $_POST['role'];
        //submit data in database
        if(preg_match("/^[a-zA-Z ]+$/", $fullname) && preg_match("/^[a-zA-Z0-9_]+$/", $username)){
            $update = "update admin SET 
                name = '$fullname',
                username = '$username',
                role = '$role'
                where id=$id
            ";
            $execute = mysqli_query($conn, $update);
            if($execute){
                $_SESSION['update_admin'] = "Admin updated successfully";
                header("Location: ".SITEURL."view_admin.php");
                exit();
            }else{
                die("Failed query". mysqli_error($conn));
            }
        }else{
            echo ' <script>
            Toastify({
            text: "fullname can only contain letters",
            duration: 5000,
            progressBar : true,
            close: true,
            gravity: "top", // top or bottom
            position: "right", // left, center or right
            backgroundColor: "#740101ff",
            stopOnFocus: true
            }).showToast()
            </script>
            ';
        }

    }
?>

<div class="container m-5">
    <div class="row">
        <div class="col-lg-6 shadow rounded p-5 mt-5">
            <form action="" method="POST">
                <h4 class="text-capitalize">update admin "<?php echo $fetch['username']; ?>"</h4>
                <div class="mb-3">
                    <label for="fullname" class="form-label">Fullname</label>
                    <input type="text" class="form-control shadow-none" id="fullname" name="name" value="<?php echo $fetch['name'] ?>">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label shadow-none">username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $fetch['username'] ?>">
                </div>
                <div class="mb-3">
                    <label for="inputState" class="form-label">Role</label>
                    <select id="inputState" class="form-select" name="role">
                        <?php if ($fetch['role'] == 'storekeeper'): ?>
                            <option value="storekeeper" selected>Storekeeper</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="admin">Admin</option>
                        <?php elseif ($fetch['role'] == 'supervisor'): ?>
                            <option value="storekeeper">Storekeeper</option>
                            <option value="supervisor" selected>Supervisor</option>
                            <option value="admin">Admin</option>
                        <?php else: ?>
                            <option value="storekeeper">Storekeeper</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="admin" selected>Admin</option>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Update Admin</button>
            </form>
        </div>
    </div>
</div>
<?php include("partials/footer.php") ?>
