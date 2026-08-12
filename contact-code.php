<?php
include "admin/connection.php";
$name = $_POST['name'];
$email = $_POST['email'];
$phonenumber = $_POST['phonenumber'];
$comments = $_POST['comments'];

$q="insert into contact (name,email,phonenumber,comments) values('$name','$email','$phonenumber','$comments')";
print $q;

if(mysqli_query($con,$q))
{
echo "success";
header("location:thanks2.php");
}
else
{
print "Connection Fail";
}          

?>