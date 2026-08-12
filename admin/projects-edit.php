<?php include "connection.php"; 
$q = "select * from projects where projectid=" . $_GET['projectid'];
$rs = mysqli_query($con, $q);
$row = mysqli_fetch_array($rs);
?>
<?php include "admin-header.php"; ?>
    
<div id="layoutSidenav_content">
    <form action="projects-edit-code.php" method="post" enctype="multipart/form-data">
        <main>

         <input type="hidden" value="<?php echo $row['projectid'] ?>" class="form-control" name="projectid" />

            <div class="container-fluid px-4">
                <h1 class="mt-4">Edit Projects</h1>
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Title</label>
                            <input type="text" value="<?php echo $row['title'] ?>" class="form-control" id="title"
                                name="title" placeholder="Enter Title">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Location</label>
                            <input type="text" value="<?php echo $row['location'] ?>" class="form-control" id="location" name="location"
                                placeholder="Enter Location">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Map</label>
                            <textarea type="text" class="form-control" id="map" name="map" placeholder="Map">
                            <?php echo $row['map'] ?>  
                        </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Plan</label>
                            <input type="text" value="<?php echo $row['plan'] ?>" class="form-control" id="plan" name="plan" placeholder="plan">
                        </div>

                        <!-- <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Poster</label>
                            <img src="../<?php echo $row['poster']?>" width="100px" />
                        </div> -->

                        

                        <input type="submit">
                    </div>
                </div>
            </div>
        </main>
    </form>




    <?php include "admin-footer.php"; ?>