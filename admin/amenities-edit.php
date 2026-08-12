<?php include "connection.php"; 

$q = "select a.*,q.title from amenities a,projects q where a.projectid=q.projectid and amenityid=" .$_GET['amenityid'];
$rs = mysqli_query($con, $q);
$row = mysqli_fetch_array($rs);

?>

<?php include "admin-header.php"; ?> 




<div id="layoutSidenav_content">
    <form action="amenities-edit-code.php" method="post" enctype="multipart/form-data">
        <main>
        <input type="hidden" value="<?php echo $row['amenityid'] ?>" class="form-control" name="amenityid" />
        
            <div class="container-fluid px-4">
                <h1 class="mt-4">Edit Amenities </h1>
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo $row['name'] ?>" placeholder="Enter Name">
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
                            <label for="exampleFormControlInput1" class="form-label">Type</label>
                            <input type="text" class="form-control" id="type" name="type" 
                            value="<?php echo $row['type'] ?>" placeholder="Enter Type">
                        </div>

                        
                        <input type="submit">
                    </div>
                </div>
        </main>
    </form>




    <?php include "admin-footer.php"; ?>