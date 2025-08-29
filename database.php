<?php

$db_host = "localhost";
$db_name = "alone_parttwo_reg_log_sys";
$db_user = "root";
$db_password = "";

$conn = mysqli_connect(
    $db_host, 
    $db_user, 
    $db_password, 
    $db_name
);

if(!$conn){
    die("Something went wrong!");
}

?>