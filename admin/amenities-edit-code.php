<?php
include "connection.php";

$amenityid = $_POST['amenityid'];
$name = $_POST['name'];
$projectid = $_POST['projectid'];
$type = $_POST['type'];


$q="update amenities set name='$name',projectid='$projectid',type='$type' where amenityid=$amenityid";

if(mysqli_query($con,$q))
{
// print "Connection Successful";
header("location:amenities-view.php");
}
else
{
print "Connection Fail";
}

?>