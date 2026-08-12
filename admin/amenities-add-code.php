<?php
include "connection.php";

$name = $_POST['name'];
$projectid = $_POST['projectid'];
$type = $_POST['type'];
// $images = $_POST['images'];
$images ="gallery/". $_FILES['images']['name'];
$imagesPath ="../gallery/". $_FILES['images']['name'];
move_uploaded_file($_FILES['images']['tmp_name'],$imagesPath);


$q="insert into amenities(name,projectid,type,images) values('$name','$projectid','$type','$images')";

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