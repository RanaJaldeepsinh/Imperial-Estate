<?php
include "admin/connection.php";
session_start();

$pid = $_POST['pid'];
$tokenpayment = $_POST['tokenpayment']; 
$uid=$_SESSION['user']['uid'];
$bookingdate= date("Y-m-d");
$status= "Pending";


$q="insert into bookings(propertyid,uid,tokenpayment,bookingdate,status) 
values('$pid','$uid','$tokenpayment','$bookingdate','$status')";

if(mysqli_query($con,$q))
{
print "Connection Successful";
header("Location:thanks.php");
}
else
{
print "Connection Fail";
}          

?>