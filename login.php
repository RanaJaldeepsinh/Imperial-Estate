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
	<!--web_fonts-->
	<link href="//fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;subset=latin-ext"
		rel="stylesheet">
	<!--//web_fonts-->
</head>

<body>
	<?php include "header.php" ?>

	<div class="form"
		style="height:800px;display:flex;justify-content:center;align-items:center;flex-direction:column;">

		<div class="form-content">
			<form action="login-code.php" method="post">
				<div class="form-info">
					<h2>Login</h2>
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

				<div class="submit-agileits">
					<input class="login" type="submit" value="login">
				</div>

				<div class="register-link" style="text-align: right; margin-right: 20px;">
					<a href="register.php" style="text-decoration: none; color: white; font-size: 30px;">Register</a>
				</div>




			</form>
		</div>



	</div>
	<?php include "footer.php" ?>
</body>

</html>