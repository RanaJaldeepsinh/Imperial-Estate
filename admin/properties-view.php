<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Properties </h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Price</th>
                                <th>Description</th>
                                
                                <th>Status</th>
                                <th>Projects</th>
                                <th>Property_type</th>
                                <th>Edit</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            if (isset($_GET['pid'])) {
                                $qdel = "delete from properties where pid=" . $_GET['pid'];
                                mysqli_query($con,$qdel);

                            }
                            $q = "select p.*,q.title from properties p,projects q where p.projectid=q.projectid";
                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td><?php echo $row['price'] ?></td>
                                    <td><?php echo nl2br($row['description']) ?></td>
                                    <td><?php echo $row['status'] ?></td>
                                    <td><?php echo $row['title'] ?></td>
                                    <td><?php echo $row['propertytype'] ?></td>
                                    <td><a class="btn btn-primary"
                                    href="properties-edit.php?pid=<?php echo $row['pid'] ?>"> Edit </a></td>
                                    <td><a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                            href="properties-view.php?pid=<?php echo $row['pid'] ?>"> Delete </a></td>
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