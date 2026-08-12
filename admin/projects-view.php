<?php include "connection.php"; ?>


<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Projects</h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>   
                                <th>Location</th>
                                <th>Plan</th>
                                <th>Poster</th>
                                <th>Images</th>
                                <th>Edit</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>
                            

                            <?php

                            if(isset($_GET['projectid'])){
                                $qdel = "delete from projects where projectid=".$_GET['projectid'];
                                mysqli_query($con,$qdel);
                                // print $qdel;
                            }                            
                                                       

                            $q = "select * from projects";
                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td><?php echo $row['title'] ?></td>
                                    <td><?php echo $row['location'] ?></td>
                                    <td><?php echo $row['plan'] ?></td>
                                    <td><img src="../<?php echo $row['poster'] ?>" style="width:100px;height:100px" /></td>
                                    <td><a href="../<?php echo $row['images'] ?>"> Pdf </a></td>
                                    <td><a class="btn btn-primary"  
                                    href="projects-edit.php?projectid=<?php echo $row['projectid'] ?>"> Edit </a></td>
                                    <td><a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                    href="projects-view.php?projectid=<?php echo $row['projectid'] ?>"> Delete </a></td>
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