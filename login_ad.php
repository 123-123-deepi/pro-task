<?php
session_start();
include 'db_connect.php';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
}
$query = "SELECT username,password From admin where username='$username' and password='admin123'";
$result = mysqli_query($conn,$query);
$row = $result->fetch_assoc();

if($row['password'] ==$password ){
        header('Location:admin_table.html'); 
    }
    if($row['password'] != $password ){
        header('Location:ad_log_err.html'); 
    }

?>