<?php
include "connection.php";

$pid=$_POST['pid'];
$price = $_POST['price'];
$description = $_POST['description'];
$location = $_POST['location'];
$status = $_POST['status'];
$projectid = $_POST['projectid'];
$propertytype = $_POST['propertytype'];

$q="update properties set price='$price',description='$description',location='$location',status='$status',projectid='$projectid',propertytype='$propertytype' where pid=$pid ";

if(mysqli_query($con,$q))
{
// print "Connection Successful";
header("location:properties-view.php");
}
else
{
print "Connection Fail";
}

?>