<?php
include "connection.php";

$title = $_POST['title'];
$location = $_POST['location'];
$map = $_POST['map'];
$plan = $_POST['plan'];

$poster ="gallery/". $_FILES['poster']['name'];
$posterPath ="../gallery/". $_FILES['poster']['name'];
move_uploaded_file($_FILES['poster']['tmp_name'],$posterPath);

$images = "pdffolder/" . $_FILES['images']['name'];
$imagesPath = "../pdffolder/" . $_FILES['images']['name'];
move_uploaded_file($_FILES['images']['tmp_name'],$imagesPath);




$q="insert into projects(title,location,map,plan,poster,images) values('$title','$location','$map','$plan','$poster','$images')";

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



 

