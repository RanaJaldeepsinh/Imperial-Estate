<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <form action="amenities-add-code.php" method="post" enctype="multipart/form-data">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Add Amenities </h1>
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name">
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
                            <input type="text" class="form-control" id="type" name="type" placeholder="Enter Type">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Image</label>
                            <input type="File" class="form-control" id="images" name="images">
                        </div>

                        <input type="submit">
                    </div>
                </div>
        </main>
    </form>




    <?php include "admin-footer.php"; ?>