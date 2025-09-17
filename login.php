<?php include("partials/toarst.php") ?>
<!-- Stylesheets -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/login.css">
<?php 
    ob_start();
    // session_start(); // Just in case it's missing
    include("config/constants.php");
    // $errors = [];
    if(isset($_POST['submit'])){
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = md5($_POST['password']); // ⚠️ Consider using password_hash for better security

        $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
        $res = mysqli_query($conn, $sql);

        if($res){
            $count = mysqli_num_rows($res);
            if($count === 1){
                //fetch names from database
                $fetch = mysqli_fetch_assoc($res);
                $id = $fetch['id'];
                $userName = $fetch['username'];
                $userImage = $fetch['image'];
                $role = $fetch['role'];

                //start session
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $userName;
                $_SESSION['user_image'] = $userImage;
                $_SESSION['role'] = $role;
                
                //successful login
                $_SESSION['login'] = "Login successfully";
                $_SESSION['user'] = $username;
                header("Location:".SITEURL);
                
                exit();
            }else{
                echo '
                <script>
                window.addEventListener("load", function() {
                    Toastify({
                        text: "Invalid username",
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        close: true,
                        stopOnFocus: true,
                        style: {
                            background: "#a50000ff"
                        }
                    }).showToast();
                });
            </script>
                ';
            }
        }else{
            die("Failed login". mysqli_error($conn));
        }
    }
?>

<!-- <h4 class="login_access" id="login_acess">hello</h4> -->
    <?php
        if(isset($_SESSION['failed_access'])){
            echo '
            <script>
                window.addEventListener("load", function() {
                    Toastify({
                        text: "Please login",
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        close: true,
                        stopOnFocus: true,
                        style: {
                            background: "#a50000ff"
                        }
                    }).showToast();
                });
            </script>

            ';
            unset($_SESSION['failed_access']);
        }
    ?>
<!-- </h4> -->



<body>
    <?php if(!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error ?>
            </div>
        <?php endforeach ?>
    <?php endif ?>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12 p-5">
                    <h1 class="text-center text-capitalize py-5">Login to start</h1>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label bold">Enter Username</label>
                            <input type="text" class="form-control shadow-none" id="username" name="username" placeholder="Enter username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Enter Password</label>
                            <input type="password" class="form-control shadow-none" id="password" name="password" placeholder="Enter password" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input shadow-none" type="checkbox" id="checked">
                            <label class="form-check-label" for="checked">Show Password</label>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary my-3 w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Password Toggle Script -->
        <script>
            const password = document.getElementById('password');
            const checked = document.getElementById('checked');
            checked.addEventListener('click', () => {
                password.type = password.type === "password" ? "text" : "password";
            });
        </script>
    </section>
</body>
