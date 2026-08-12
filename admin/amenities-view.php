<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Amenities </h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Projects</th>
                                <th>Type</th>
                                <th>Image</th>
                                <th>Edit</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            if(isset($_GET['amenityid'])) {
                                $qdel = "delete from amenities where amenityid=".$_GET['amenityid'];
                                mysqli_query($con,$qdel);

                            } 
                            //$q = "select * from amenities";
                            $q = "select a.*,q.title from amenities a,projects q where a.projectid=q.projectid";

                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['title'] ?></td>
                                    <td><?php echo $row['type'] ?></td>
                                    <td><img src="../<?php echo $row['images'] ?>" style="height=100px" width="100px" /> </td>
                                    <td><a class="btn btn-primary"
                                    href="amenities-edit.php?amenityid=<?php echo $row['amenityid'] ?>"> Edit </a></td>
                                    <td><a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                    href="amenities-view.php?amenityid=<?php echo $row['amenityid'] ?>"> Delete </a></td>
                                </tr>
                                <?php
                            }
                            ?>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>




    <?php include "admin-footer.php"; ?>