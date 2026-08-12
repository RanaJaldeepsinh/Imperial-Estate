<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<?php 
session_start();
include "admin/connection.php"; 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Imperial Estates</title>
    <!-- Meta-tags -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="keywords" content="Tract Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, Sony Ericsson, Motorola web design" />
    <script type="application/x-javascript">
        addEventListener("load", function () {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <!-- //Meta-tags -->
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" /><!-- //Bootstrap Css -->
    <link href="css/font-awesome.css" rel="stylesheet"><!-- //Font-awesome Css -->
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" /><!-- //Required Css -->
    <link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen"><!-- //Gallery Css -->
    <!--fonts-->
    <link href="//fonts.googleapis.com/css?family=Megrim" rel="stylesheet">
    <link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,300,400,600,700" rel="stylesheet">
    <link href="//fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
    <!--//fonts-->

</head>

<body>
    <!--Slider-->
    <div class="inner-bnr">
        <!-- header -->
        <div class="header">
            <div class="container">
                <div class="w3l_header_left">
                    <ul>
                        <li><span class="fa fa-envelope" aria-hidden="true"></span> <a
                                href="mailto:info@example.com">imperial@gmail.com</a></li>
                    </ul>
                </div>
                <div class="w3l_header_right">
                    <div class="w3ls-social-icons">
                        <a class="facebook" href="#"><span class="fa fa-facebook"></span></a>
                        <a class="twitter" href="#"><span class="fa fa-twitter"></span></a>
                        <a class="pinterest" href="#"><span class="fa fa-pinterest-p"></span></a>
                        <a class="linkedin" href="#"><span class="fa fa-linkedin"></span></a>
                    </div>
                </div>
                <div class="clearfix"> </div>
            </div>
        </div>

        <div class="header-bottom">
            <div class="container-fluid">
                <nav class="navbar navbar-default">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                            data-target="#bs-example-navbar-collapse-1">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <div class="logo">
                            <h1><a class="navbar-brand" href="index.php"><span>I</span>mperial
                                    <span>E</span>states</a>
                            </h1>
                        </div>
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse nav-wil" id="bs-example-navbar-collapse-1">

                        <?php include "menu.php"; ?>

                    </div>
                    <!-- /.navbar-collapse -->
                </nav>
            </div>
        </div>
    </div>
    <!--//Slider-->
    <!--//Header-->

    <!--Categories-->
    <div class="gallery" id="gallery">
        <div class="container">
        <?php
                $q = "select * from projects where projectid=" . $_GET['projectid'];
                $rs = mysqli_query($con, $q);
                $row = mysqli_fetch_array($rs);
                ?>
            <h3 class="tittle">Booking in <?php echo $row['title'] ?> </h3>
            <p class="heading-btm-w3ls"></p>
            <div class="agile_gallery_grids w3-agile demo">



                <div class="col-md-4 col-sm-4 col-xs-4 ">
                    <div class="">
                        <a title="" href="project-single.php?projectid=<?php echo $row['projectid']; ?>">
                            <img src="<?php echo $row['poster'] ?>" alt=" " style="width:100%;height:200px"
                                class="img-responsive" />
                            <div class="p-mask">
                                <h4>
                                    <?php echo $row['title'] ?>
                                </h4>
                                <p style="color:black"><?php echo $row['location'] ?></p>


                            </div>
                        </a>
                    </div>

                </div>

                <div class="col-md-8 col-sm-8 col-xs-8 ">
                    <form action="booking-code.php" method="post">
                       <p style="margin:30px">
                            Property : 
                        </p>
                        <p style="margin:30px">
                        
                        
                            <select name="pid" class="form-control">

                                <?php
                                $q = "select * from properties where  projectid=" . $_GET['projectid'] . " and pid not in (select propertyid from bookings)";
                                $rsProject = mysqli_query($con, $q);
                                while ($rowProject = mysqli_fetch_array($rsProject)) {
                                    ?>
                                    <option value="<?php echo $rowProject['pid']; ?>">
                                        <?php echo $rowProject['description']; ?></optoin>
                                    <?php } ?>

                            </select>

                        </p>
                        <p style="margin:30px">
                            Token Amount : 
                        </p>
                        <p style="margin:30px">
                            <input type="text" name="tokenpayment" readonly value="251000" id="" />            
                        </p>
                        <?php  if(isset($_SESSION['user'])){ ?>
                        <p style="margin:30px">
                            <button class="btn btn-primary" type="submit">Submit </button>
                        </p>
                        <?php } else { ?>
                                <a href="login.php"> Required login </a>
                        <?php } ?>
                    </form>
                </div>


            </div>
        </div>

        <div class="container" style="margin-top:40px">

            <h3 style="margin-bottom:40px">Amenities</h3>

            <div class="row">


                <?php
                $q = "select * from amenities where projectid=" . $_GET['projectid'];

                $rsa = mysqli_query($con, $q);
                while ($rowa = mysqli_fetch_array($rsa)) {
                    ?>

                    <div class="col-md-4">

                        <h3><?php echo $rowa['name'] ?> </h3>
                        <img src="<?php echo $rowa['images'] ?>" style="height:300px;width:100%" />

                    </div>
                    <?php
                }
                ?>

            </div>

        </div>
    </div>
    <!--//Categories-->

    <?php include "footer.php"; ?>

    <!-- js -->
    <script type="text/javascript" src="js/jquery-2.2.3.min.js"></script>
    <!--gallery -->
    <script src="js/jquery.chocolat.js"></script>
    <!--light-box-files -->
    <script type="text/javascript">
        $(function () {
            $('.gallery-grid1 a').Chocolat();
        });
    </script>
    <!-- //gallery -->
    <!-- start-smoth-scrolling -->
    <script type="text/javascript" src="js/move-top.js"></script>
    <script type="text/javascript" src="js/easing.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            $(".scroll").click(function (event) {
                event.preventDefault();
                $('html,body').animate({
                    scrollTop: $(this.hash).offset().top
                }, 1000);
            });
        });
    </script>
    <!-- start-smoth-scrolling -->
    <!-- smooth scrolling -->
    <script type="text/javascript">
        $(document).ready(function () {
            /*
                var defaults = {
                containerID: 'toTop', // fading element id
                containerHoverID: 'toTopHover', // fading element hover id
                scrollSpeed: 1200,
                easingType: 'linear' 
                };
            */
            $().UItoTop({
                easingType: 'easeOutQuart'
            });
        });
    </script>


    <a href="#home" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
    <!-- //smooth scrolling -->
    <script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>

</body>

</html>