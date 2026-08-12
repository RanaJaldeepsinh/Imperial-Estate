<?php
include "admin/connection.php";
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$contactno = $_POST['contactno'];
$gender = $_POST['gender'];

$q="insert into users(name,email,password,cpassword,contactno,gender) values('$name','$email','$password','$cpassword','$contactno','$gender')";

if(mysqli_query($con,$q))

header("location:index.php");

else

print "Connection Fail";
           

?>