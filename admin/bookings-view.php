<?php include "connection.php"; ?>

<?php include "admin-header.php"; ?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Bookings </h1>
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>User</th>
                                <th>Booking_date</th>
                                <th>Status</th>
                                <th>Token_payment</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php
                             if(isset($_GET['status'])){
                                $qdelete = "update bookings set status='Booked' where bid=" . $_GET['bid'];
                                mysqli_query($con,$qdelete);
                             }
                             else if(isset($_GET['bid'])){
                                $qdel = "delete from bookings where bid=".$_GET['bid'];
                                mysqli_query($con,$qdel);

                            } 
                            $q = "select b.*,q.title,p.description,u.name,u.email,u.contactno 
                                  from bookings b,properties p, users u,projects q 
                                where b.propertyid=p.pid and b.uid=u.uid and p.projectid=q.projectid";
                            $rs = mysqli_query($con, $q);
                            while ($row = mysqli_fetch_array($rs)) {
                                ?>

                                <tr>
                                    <td>
                                        <?php echo $row['title'] ?> <br>
                                        <?php echo $row['description'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['name'] ?> <br>
                                        <?php echo $row['contactno'] ?> <br>
                                        <?php echo $row['email'] ?> 
                                    </td>
                                    <td><?php echo $row['bookingdate'] ?></td>
                                    <td><?php echo $row['status'] ?></td>
                                    <td><?php echo $row['tokenpayment'] ?></td>
                                    <td>
                                
                                    <?php 
                                    if($row['status']!='Booked'){?>
                                    <a class="btn btn-primary" onclick="return confirm('Do you want to confirm')"
                                    href="bookings-view.php?status=Booked&bid=<?php echo $row['bid'] ?>"> Confirm </a>
                                    <?php } ?>
                                    <br> <br>
                                    <a class="btn btn-danger" onclick="return confirm('Do you want to delete')"
                                    href="bookings-view.php?bid=<?php echo $row['bid'] ?>"> Delete </a>
                                
                                </td>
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