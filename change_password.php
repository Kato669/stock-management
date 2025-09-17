<?php
    ob_start();
    include("partials/header.php");
    include("partials/sidebar.php");

    if(isset($_GET['id'])){
        $password_id = intval($_GET['id']);
        if(isset($_POST['submit'])){
            $current_password = md5($_POST['current_password']);
            $npassword = md5($_POST['new_password']);
            $cpassword = md5($_POST['confirm_password']);
            

            $select_password = "select * from admin where id=$password_id";
            $execute = mysqli_query($conn, $select_password);

            if($execute && mysqli_num_rows($execute) > 0){
                $fetch = mysqli_fetch_assoc($execute);
                $pass = $fetch['password'];

                if ($current_password === $pass) {
                    if ($npassword === $cpassword) {
                        $update_password = "update admin SET
                            password = '$npassword'
                            WHERE id=$password_id
                        ";
                        $res = mysqli_query($conn, $update_password);
                        if($res){
                            // $_SESSION['password_changed'] = "password changed successfully";
                            header("Location:".SITEURL. 'login.php');
                        }else{
                            die("Failed query".mysqli_error($conn));
                        }
                        
                    } else {
                        echo ' 
                        <script>
                            Toastify({
                                text: "new password and current password do not match",
                                duration: 5000,
                                close: true,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "rgba(205, 10, 10, 1)",
                                stopOnFocus: true
                            }).showToast();
                        </script>';
                    }
                } else {
                    echo ' 
                    <script>
                        Toastify({
                            text: "Current password is incorrect",
                            duration: 5000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#ea0000",
                            stopOnFocus: true
                        }).showToast();
                    </script>';
                }

            }else{
                die("Failed execution" . mysqli_error($conn));
            }
        }
    }else{
        header("Location:".SITEURL);
        exit();
    }
?>

<div class="container">
    <div class="row">
        <div class="col-lg-6 m-5 p-5 shadow rounded">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="current_password" class="form-label"><b>Current Password</b></label>
                    <input type="password" name="current_password" class="form-control shadow-none show_pass" id="current_password" placeholder="Enter current password">
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label"><b>New Password</b></label>
                    <input type="password" name="new_password" class="form-control shadow-none show_pass" id="new_password" placeholder="Enter new password">
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label"><b>Confirm Password</b></label>
                    <input type="password" name="confirm_password" class="form-control shadow-none show_pass" id="confirm_password" placeholder="confirm password">
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input shadow-none" type="checkbox" value="" id="show_password">
                        <label class="form-check-label" for="show_password">
                            Show Password
                        </label>
                    </div>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </div>
</div>

<?php include("partials/footer.php") ?>
<script>
    const show_password = document.getElementById('show_password');
    const show_pass = document.querySelectorAll('.show_pass');

    show_password.addEventListener('click', ()=>{
        show_pass.forEach((pass)=>{
            pass.type = pass.type === "password"?"text":"password";
        })
    })
</script>