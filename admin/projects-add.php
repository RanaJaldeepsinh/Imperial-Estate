<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
<form action="projects-add-code.php" method="post" enctype="multipart/form-data">   
<main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add Projects </h1>
            <div class="card mb-4">
                <div class="card-body">

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title"name="title"
                            placeholder="Enter Title">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location"
                            placeholder="Enter Location">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Map</label>
                        <input type="text" class="form-control" id="map" name="map"
                            placeholder="Enter Map">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Plan</label>
                        <input type="text" class="form-control" id="plan" name="plan"
                            placeholder="Enter plan">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Poster</label>
                        <input type="file" class="form-control" id="poster" name="poster"
                            placeholder="poster">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Images</label>
                        <input type="file" class="form-control" id="images" name="images"
                            placeholder="images">
                    </div>

                    <input type="submit">
                </div>
            </div>
        </div>
    </main>
    </form>




    <?php include "admin-footer.php"; ?>