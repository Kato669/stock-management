<?php 
    include('partials/header.php'); 
    if($_SESSION['role'] !== 'admin'){
        header("Location: " . SITEURL);
        exit();
    }
?>
<?php include('partials/sidebar.php'); ?>

<div class="container mt-4">
    <a href="<?php echo SITEURL ?>add_admin.php" class="btn btn-primary text-capitalize my-4">add admin</a>
    <?php
        if(isset($_SESSION['admin_added'])){
            echo ' <script>
            Toastify({
            text: "Admin added successfully",
            duration: 5000,
            progressBar : true,
            close: true,
            gravity: "top", // top or bottom
            position: "right", // left, center or right
            backgroundColor: "#014004ff",
            stopOnFocus: true
            }).showToast()
            </script>
            ';
            unset($_SESSION['admin_added']);
        }
        if(isset($_SESSION['delete_admin'])){
            echo ' <script>
            Toastify({
            text: "Admin deleted successfully",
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
            unset($_SESSION['delete_admin']);
        }
        if(isset($_SESSION['update_admin'])){
            echo ' <script>
            Toastify({
            text: "Admin updated successfully",
            duration: 5000,
            progressBar : true,
            close: true,
            gravity: "top", // top or bottom
            position: "right", // left, center or right
            backgroundColor: "#004626ff",
            stopOnFocus: true
            }).showToast()
            </script>
            ';
            unset($_SESSION['update_admin']);
        }
        
    ?>
    <div class="row">
        <div class="col-lg-12 my-3">
           <table id="example" class="display table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Sn</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "select * from admin";
                        $res = mysqli_query($conn, $sql);
                        if(!$res){
                            die("Failed query" . mysqli_error($conn));
                        }else{
                            $count = mysqli_num_rows($res);
                            if($count > 0){
                                $sn=1;
                                while($row = mysqli_fetch_assoc($res)){
                                    $id = $row['id'];
                                    $fullname = $row['name'];
                                    $username = $row['username'];
                                    $role = $row['role'];
                                    $image = $row['image'];
                                    ?>
                                    <tr>
                                        <td><?php echo $sn++ ?></td>
                                        <td><?php echo $fullname?></td>
                                        <td><?php echo $username ?></td>
                                        <td><?php echo $role ?></td>
                                        <td>
                                            <a href="<?php SITEURL ?>delete_admin.php?id=<?php echo $id ?>&image=<?php echo $image ?>" onclick="return confirm('Do you want to delete?')" class="btn btn-danger">
                                                <i class="fa-solid fa-trash"></i>
                                                Delete
                                            </a>
                                            <a href="<?php echo SITEURL ?>edit_admin.php?id=<?php echo $id ?>" class="btn btn-primary">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit
                                            </a>
                                        </td>
                                        
                                    </tr>
                                    <?php
                                }
                            }else{
                                echo "No admin available";
                            }
                        }
                    ?>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>

<!-- Required Scripts for DataTables -->


<script>
    	
    new DataTable('#example');
</script>
