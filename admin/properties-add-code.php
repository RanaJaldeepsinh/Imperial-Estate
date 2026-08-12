<?php
include "connection.php";

$price = $_POST['price'];
$description = $_POST['description'];
$location = $_POST['location'];

$status = $_POST['status'];
$projectid = $_POST['projectid'];
$propertytype = $_POST['propertytype'];

$q="insert into properties(price,description,location,status,projectid,propertytype) values ('$price','$description','$location','$status','$projectid','$propertytype')";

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