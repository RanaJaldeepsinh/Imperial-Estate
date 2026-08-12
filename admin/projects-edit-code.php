<?php
include "connection.php";

$projectid= $_POST['projectid'];
$title = $_POST['title'];
$location = $_POST['location'];
$map = $_POST['map'];
$plan = $_POST['plan'];


$q="update projects set title='$title',location='$location',map='$map',plan='$plan' where projectid=$projectid";

if(mysqli_query($con,$q))
{   
// print "Connection Successful";
header("location:projects-view.php");

}
else
{
print "Connection Fail";
}

?> 



 

