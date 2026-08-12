<?php include "connection.php";?>

<?php include "admin-header.php"; 
$q="select p.*,q.title from properties p,projects q where p.projectid=q.projectid and pid=". $_GET['pid'];
$rs=mysqli_query($con, $q);

$row=mysqli_fetch_array($rs);

?>


<div id="layoutSidenav_content">
    <form action="properties-edit-code.php" method="post" enctype="multipart/form-data">
        <main>
        <input type="hidden" value="<?php echo $row['pid'] ?>" class="form-control" name="pid" />
        
            <div class="container-fluid px-4">
                <h1 class="mt-4">Edit Properties </h1>
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Price</label>
                            <input type="text" class="form-control" id="price" name="price"
                            value="<?php echo $row['price'] ?>" placeholder="Enter Price">
                        </div>


                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description"
                            value="<?php echo $row['description'] ?>"  placeholder="Enter Description">
                        </div>


                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" name="location"
                             value="<?php echo $row['location'] ?>"     placeholder="Enter Location">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Status</label>
                            <input type="text" class="form-control" id="status" name="status"
                            value="<?php echo $row['status'] ?>" placeholder="Enter Status">
                        </div>
                        
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Project</label>

                            <select name="projectid" class="form-control">

                                <?php
                                $q = "select * from projects";
                                $rsProject = mysqli_query($con, $q);
                                while ($rowProject = mysqli_fetch_array($rsProject)) {
                                    ?>
                                    <option value="<?php echo $rowProject['projectid']; ?>">
                                        <?php echo $rowProject['title']; ?></optoin>
                                    <?php } ?>

                            </select>

                        </div>


                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Property_type</label>
                            <input type="text" class="form-control" id="property_type" name="propertytype"
                            value="<?php echo $row['propertytype'] ?>" placeholder="Enter Property_type">
                        </div>

                        <input type="submit">


                    </div>
                </div>
            </div>
        </main>
    </form>



    <?php include "admin-footer.php"; ?>