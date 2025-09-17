<?php 
    // session_start();
    if(!isset($_SESSION['user'])){
        $_SESSION['failed_access'] = "Please login";
        header("Location: login.php");
        exit();
    }
?>