<?php 
  include('./config/constants.php');
  include("not_logged.php");

  if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $user_image = $_SESSION['user_image'];
   }else{
    header("Location:".SITEURL. "login.php");
    exit();
  }
 ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMS - Store Management System</title>
    <!-- toarst link -->
     <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
     <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <!-- bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" >
    <!-- css link -->
     <!-- fontawesome link -->
      <script src="https://kit.fontawesome.com/78e0d6a352.js" crossorigin="anonymous"></script>
      <!-- toarst link -->
     <!-- <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css"> -->
     <!--  toarst query -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
     <link rel="stylesheet" href="css/style.css">
     <!-- charts code -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  </head>
  <body>
    <!-- header starts -->
    <div class="container-fluid header">
      <div class="row">
        <div class="col-lg-6">
          <h1>SMS- Store Management System</h1>
        </div>
        <div class="col-lg-6 right">
          <?php if(!empty($user_image)): ?>
            <img src="<?php echo SITEURL ?>images/admin/<?php echo $user_image ?>" class="img-fluid" alt="">
            <?php else: ?>
              <img src="<?php echo SITEURL ?>images/user.jpg" class="img-fluid" alt="">
          <?php endif; ?>
          <!-- username -->
           <p style="padding: 0 10px;"><?php echo $username ?></p>
          <!-- dropdown -->
          <div class="btn-group">
            <i class="fa-solid fa-caret-down" data-bs-toggle="dropdown"></i>
            <ul class="dropdown-menu bg-dark" style="list-style: none;">
              <li>
                <!-- update user -->
                <a href="<?php echo SITEURL ?>change_profile.php?id=<?php echo $user_id; ?>" style="color: #fff !important; font-size: 15px;">
                  <i class="fa-solid fa-user">
                    <span style="padding: 0 4px; font-size: 12px;">My Profile</span>
                  </i>
                </a>
                <!-- change password -->
                <a href="<?php echo SITEURL ?>change_password.php?id=<?php echo $user_id; ?>" style="color: #fff !important; font-size: 12px;">
                  <i class="fa-solid fa-key">
                    <span style="padding: 0 4px; font-size: 10px;">Change Password</span>
                  </i>
                </a>
                
              </li>
              <li>
                <a href="<?php echo SITEURL ?>logged.php">
                  <i class="fa-solid fa-right-from-bracket" style="font-size: 12px;"><span style="padding: 0 4px;"></span>Logout</i>
                </a>
              </li>
            </ul>
          </div>
          
        </div>
      </div>
    </div>
    <div class="stock_body">