<?php

include "admin/connection.php";

session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$qadmin = "select * from admins where email='$email' and password='$password'";
$quser = "select * from users where email='$email' and password='$password'";

$rsadmin = mysqli_query($con, $qadmin);
$rsuser = mysqli_query($con, $quser);

print $quser;

if ($rowadmin = mysqli_fetch_array($rsadmin)) {

    $_SESSION['admin'] = $rowadmin;
    echo "admin connected";
    header("location:admin/index.php");

} else if ($rowuser = mysqli_fetch_array($rsuser)) {
    $_SESSION['user'] = $rowuser;
    echo "user connected";
    header("location:index.php");

} else {
    echo "connection failed";
    header("location:login.php");

}
?>