<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Reviews </h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Property</th>
                                <th>Date</th>
                                <th>Comment</th>
                                <th>Rating</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            if(isset($_GET['rid'])){
                                $qdel = "delete from reviews where rid=".$_GET['rid'];
                                mysqli_query($con,$qdel);

                            } 
                            $q = "select a.*,b.name,c.propertytype from reviews a,users b,properties c where a.pid=c.pid and a.uid=b.uid";
                            // print $q;

                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['propertytype'] ?></td>
                                    <td><?php echo $row['rdate'] ?></td>
                                    <td><?php echo $row['comments'] ?></td>
                                    <td><?php echo $row['rating'] ?></td>
                                    <td><a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                    href="reviews-view.php?rid=<?php echo $row['rid'] ?>"> Delete </a></td>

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