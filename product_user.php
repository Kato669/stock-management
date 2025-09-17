<?php 
    include("partials/header.php");
    include("partials/sidebar.php");

    // User deleted message
    if(isset($_SESSION['user_deleted'])){
        echo '<script>
            Toastify({
                text: "User deleted successfully",
                duration: 3000,
                backgroundColor: "#8dca09ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['user_deleted']);
    }

    // User updated message
    if(isset($_SESSION['pdt_user_edit'])){
        echo '<script>
            Toastify({
                text: "User updated successfully",
                duration: 3000,
                backgroundColor: "#8dca09ff",
                position: "right",
                gravity: "top",
                close: true
            }).showToast();
        </script>';
        unset($_SESSION['pdt_user_edit']);
    }

    // Add user form handling
    if(isset($_POST['add_user'])){
        $username = mysqli_real_escape_string($conn, htmlspecialchars($_POST['user_name']));
        $phone_number = mysqli_real_escape_string($conn, htmlspecialchars($_POST['phone_number']));

        // Username allows only letters and spaces
        $user_string = preg_match("/^[a-zA-Z ]+$/", $username);
        // Phone number should not contain letters
        $phone_string = preg_match("/[a-zA-Z]/", $phone_number);

        if($user_string){
            if(!$phone_string){
                // Check if user already exists
                $select_user = "SELECT * FROM stock_user WHERE user_name='$username'";
                $execute_user = mysqli_query($conn, $select_user);
                if(!$execute_user){
                    die("Failed execution: " . mysqli_error($conn));
                }

                if(mysqli_num_rows($execute_user) == 0){
                    // Insert new user
                    $sql = "INSERT INTO stock_user (user_name, phone_number) 
                            VALUES ('$username', '$phone_number')";
                    $res = mysqli_query($conn, $sql);
                    if($res){
                        echo '<script>
                            Toastify({
                                text: "New user added",
                                duration: 3000,
                                backgroundColor: "#035f40",
                                position: "right",
                                gravity: "top",
                                close: true
                            }).showToast();
                        </script>';
                    }
                } else {
                    echo '<script>
                        Toastify({
                            text: "User already exists",
                            duration: 3000,
                            backgroundColor: "#8dca09ff",
                            position: "right",
                            gravity: "top",
                            close: true
                        }).showToast();
                    </script>';
                }

            } else {
                echo '<script>
                    Toastify({
                        text: "Phone number can\'t contain letters",
                        duration: 3000,
                        backgroundColor: "#8dca09ff",
                        position: "right",
                        gravity: "top",
                        close: true
                    }).showToast();
                </script>';
            }
        } else {
            echo '<script>
                Toastify({
                    text: "Username can only contain letters",
                    duration: 3000,
                    backgroundColor: "#78c200ff",
                    position: "right",
                    gravity: "top",
                    close: true
                }).showToast();
            </script>';
        }
    }
?>

<!-- Modal -->
<div class="modal fade" id="user" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add a new user</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Form starts -->
        <form action="" method="POST">
            <div class="mb-3">
                <label for="user_name" class="form-label">User Name</label>
                <input type="text" name="user_name" class="form-control shadow-none" id="user_name" placeholder="Enter user name" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="phone_number" class="form-label">Phone Number</label>
                <input type="text" name="phone_number" class="form-control shadow-none" id="phone_number" placeholder="+256 7000000" required autocomplete="off">
            </div>
            <button type="submit" name="add_user" class="btn btn-secondary text-capitalize">Add Stock User</button>
        </form>
        <!-- Form ends -->
      </div>
    </div>
  </div>
</div>

<!-- Add User Button -->
<div class="container">
    <div class="row">
        <div class="col-lg-6 mt-3">
            <button type="button" class="btn btn-primary text-capitalize" data-bs-toggle="modal" data-bs-target="#user">
                Add User
            </button>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="container">
    <div class="row">
        <div class="col-lg-12 my-5 ml-3">
            <table id="view_category" class="display">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>User Name</th>
                        <th>Phone Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $select_display = "SELECT * FROM stock_user";
                        $execute_display = mysqli_query($conn, $select_display);
                        if(!$execute_display){
                            die("Failed execution: " . mysqli_error($conn));
                        }
                        $sn = 1;
                        while($fetch_user = mysqli_fetch_assoc($execute_display)){
                            $user_id = $fetch_user['id'];
                            $user = $fetch_user['user_name'];
                            $user_phone = $fetch_user['phone_number'];
                            ?>
                            <tr>
                                <td><?php echo $sn++ ?></td>
                                <td><?php echo $user ?></td>
                                <td><?php echo $user_phone ?></td>
                                <td>
                                    <a onclick="return confirm('Do you want to delete this user?')" 
                                       href="<?php echo SITEURL ?>product_user_delete.php?id=<?php echo $user_id ?>" 
                                       class="btn btn-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                    <a class="btn btn-primary" 
                                       href="<?php echo SITEURL ?>pdt_user_edit.php?id=<?php echo $user_id ?>">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("partials/footer.php") ?>

<script>
    new DataTable('#view_category');
</script>
