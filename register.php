<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <!-- meta_tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="keywords"
        content="connective login form a Flat Responsive Widget,Login form widgets, Sign up Web forms , Login signup Responsive web form,Flat Pricing table,Flat Drop downs,Registration Forms,News letter Forms,Elements" />
    <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
function hideURLbar(){ window.scrollTo(0,1); } </script>
    <!-- Meta_tag_Keywords -->

    <link href="login_layout/css/style.css" rel="stylesheet" type="text/css" media="all"><!--style_sheet-->
    <link href="login_layout/css/font-awesome.min.css" rel="stylesheet" type="text/css" media="all">
    <!--font_awesome_icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--web_fonts-->
    <link href="//fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;subset=latin-ext"
        rel="stylesheet">
    <!--//web_fonts-->

    <style>
        .new {
            margin-right: 80px;
            margin-left: 20px;
            
            display: flex;
            /* Space between radio buttons */
            align-items: center;
            /* Vertically center the radio button and text */
            color: #788484;
            /* Set text color to white */
        }
    </style>

</head>

<body>
    <?php include "header.php" ?>
    <div class="form"
        style="height:1000px;display:flex;justify-content:center;align-items:center;flex-direction:column;width:100%;">

        <div class="form-content">
            <form action="register-add-code.php" method="post">
                <div class="form-info">
                    <h2>Register</h2>
                </div>
                <div class="pass-w3l">
                    <!---728x90--->
                    <span class="i2"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                    <input class="name" type="text" name="name" placeholder="Name" required pattern="[a-zA-Z ]{4,50}">
                </div>

                <div class="email-w3l">
                    <span class="i1"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <input class="email" type="email" name="email" placeholder="Email" required="">
                </div>
                <div class="pass-w3l">
                    <!---728x90--->
                    <span class="i2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
                    <input class="pass" type="password" name="password" placeholder="Password" required="">
                </div>
                <div class="pass-w3l">
                    <!---728x90--->
                    <span class="i1"><i class="fa fa-unlock" aria-hidden="true"></i></span>
                    <input class="pass" type="password" name="cpassword" placeholder="ConfirmPassword" required="">
                </div>
                <div class="pass-w3l">
                    <!---728x90--->
                    <span class="i1"><i class="fa-solid fa-phone"></i></span>
                    <input class="pass" type="text" name="contactno" placeholder="ContactNumber" required
                        pattern="[0-9]{10}">
                </div>
                <!-- <div class="pass-w3l"> -->
                <!---728x90--->
                <!-- <span class="i1"><i class="fa-solid fa-mars-and-venus"></i></span>
                    <input class="pass" type="text" name="gender" placeholder="Gender" required pattern="[a-zA-Z]}">
                </div> -->

                <div class="new">


                    <input type="radio" name="gender" value="male" required>
                    &nbsp;Male &nbsp;
                    <input type="radio" name="gender" value="female" required>
                    &nbsp; Female &nbsp;
                    <input type="radio" name="gender" value="other" required>
                    &nbsp;Others&nbsp;
                </div>


                <div class="form-check">



                    <div class="clear"></div>
                </div>
                <div class="submit-agileits">
                    <input class="login" type="submit" value="login">
                </div>

            </form>
        </div>



    </div>
    <?php include "footer.php" ?>
</body>

</html>