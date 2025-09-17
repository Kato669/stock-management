<?php 
    
    session_start();
    define('SITEURL', 'http://localhost/stock/');
    define('LOCALHOST', 'localhost');
    define('USERNAME', 'root');
    define('PASSWORD', "");
    define("DBNAME" , 'stock');
    
    $conn  = mysqli_connect(LOCALHOST, USERNAME, PASSWORD);
    if(!$conn){
        die('Connection failed'. mysqli_connect_error());
    }
    $db_conn = mysqli_select_db($conn, DBNAME);


?>