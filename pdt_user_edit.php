<?php 
    ob_start();
    include("partials/header.php"); 
    include("partials/sidebar.php");

    if(isset($_GET['id'])){
        $user_id = intval($_GET['id']);
        // $select_data = mysqli_query($conn, $)
        $select = "select * from stock_user where id=$user_id";
        $res = mysqli_query($conn, $select);
        if(!$res){
            die("Failed query". mysqli_error($conn));
        }
        $fetch = mysqli_fetch_assoc($res);
    }else{
        header("Location:".SITEURL.'producer_user.php');
    }

    if(isset($_POST['add_user'])){
        // echo "<script>alert('button clicked')</script>";
        $user_pdt = mysqli_real_escape_string($conn, htmlspecialchars($_POST['user_name']));
        $phone_number = mysqli_real_escape_string($conn, htmlspecialchars($_POST['phone_number']));
        
        $userStrng = preg_match("/^[a-zA-Z ]+$/", $user_pdt);
        if($userStrng){
            $sql = "SELECT * FROM stock_user WHERE user_name='$user_pdt' AND id != $user_id";
            $execute = mysqli_query($conn, $sql);
            if(!$execute){
                die("Failed execution".mysqli_error($conn));
            }
            $row = mysqli_num_rows($execute);
            if($row == 0){
                $update = "UPDATE stock_user SET
                    user_name = '$user_pdt',
                    phone_number = '$phone_number'
                    WHERE id=$user_id
                ";
                $execute_update = mysqli_query($conn, $update);
                if($execute_update){
                    $_SESSION['pdt_user_edit'] = "user updated successfully";
                    header("Location:".SITEURL."product_user.php");
                }
            }else{
                echo '<script>
                Toastify({
                    text: "user name already exist",
                    duration: 3000,
                    backgroundColor: "#8dca09ff",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
            }
        }else{
            echo '<script>
                Toastify({
                    text: "user name can only contain letters",
                    duration: 3000,
                    backgroundColor: "#8dca09ff",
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
        <div class="col-lg-6 m-5 p-5 shadow rounded">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="user_name" class="form-label">User Name</label>
                    <input type="text" name="user_name" class="form-control shadow-none" id="user_name" value="<?php echo $fetch['user_name'] ?>" >
                </div>
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control shadow-none" id="phone_number" value="<?php echo $fetch['phone_number'] ?>" >
                </div>
                <button type="submit" name="add_user" class="btn btn-secondary text-capitalize">update stock user</button>
            </form>
      
        </div>
    </div>
</div>

<?php include("partials/footer.php") ?>