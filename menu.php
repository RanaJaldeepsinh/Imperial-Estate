
<nav class="cl-effect-1" id="cl-effect-1">
							<ul class="nav navbar-nav">
								<li class=""><a href="index.php" data-hover="Home">Home</a></li>
								
								<li><a href="project.php" data-hover="Project">Project</a></li>

								<?php 
								if(!isset($_SESSION['user'])){
								?>
								<li><a href="login.php" data-hover="Login">Login</a></li>
								<li><a href="register.php" data-hover="Register">Register</a></li>
								
								<?php } else { ?>
								
								<li><a href="logout.php" data-hover="Register">Logout</a></li>

								<?php } ?>
								<li><a href="contact.php" data-hover="Contact">Contact</a></li>
							</ul>
						</nav>