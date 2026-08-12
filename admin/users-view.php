<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Users</h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact Us</th>
                                <th>Gender</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                             if(isset($_GET['uid'])){
                                $qdel = "delete from users where uid=".$_GET['uid'];
                                mysqli_query($con,$qdel);

                            } 
                            $q = "select * from users";
                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['email'] ?></td>
                                    <td><?php echo $row['contactno'] ?></td>
                                    <td><?php echo $row['gender'] ?></td>
                                    <td><a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                    href="users-view.php?uid=<?php echo $row['uid'] ?>"> Delete </a></td>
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