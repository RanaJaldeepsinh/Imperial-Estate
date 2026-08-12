<?php
include "header.php"
?>
	

	<div class="contact-agile contact-page">
		<div class="container">
			<h3 class="tittle">Get in Touch</h3>
			<p class="heading-btm-w3ls"></p>
			<div class="contact-eql">
				<div class="contact-left">
					<h4>About Us</h4>
					<p class="para-w3-agileits">"Turning your real estate dreams into reality with expertise, integrity, and personalized service."</p>
					<h4>Find Us</h4>
					<div class="add-info">
						<span class="fa fa-map-marker" aria-hidden="true"></span>
						<p>Imperial Mall, 105, near MP Shah Commerce Collage, Ram Nagar, Wadhwan, Surendranagar, Gujarat 363002</p>
					</div>
					<div class="add-info">
						<span class="fa fa-phone" aria-hidden="true"></span>
						<p>+91 9173617903</p>
					</div>
					<div class="add-info">
						<span class="fa fa-envelope" aria-hidden="true"></span>
						<p><a href="mailto:info@example.com">imperial@gamil.com</a></p>
					</div>
					<div class="w3ls-social-icons">
						<a class="facebook" href="#"><span class="fa fa-facebook"></span></a>
						<a class="twitter" href="#"><span class="fa fa-twitter"></span></a>
						<a class="pinterest" href="#"><span class="fa fa-pinterest-p"></span></a>
						<a class="linkedin" href="#"><span class="fa fa-linkedin"></span></a>
					</div>
				</div>
				<div class="contact-middle">
					<h4>Write to Us</h4> 
					<form action="contact-code.php" method="post">
						<div class="form-fields-agileinfo">
							<p>Name</p>
							<input type="text" name="name" placeholder=" " required pattern="[a-zA-Z ]{4,50}" />
						</div>
						<div class="form-fields-agileinfo">
							<p>Email</p>
							<input type="email" name="email" placeholder=" " required="" />
						</div>
						<div class="form-fields-agileinfo">
							<p>Phone Number</p>
							<input type="text" name="phonenumber" placeholder=" " required pattern="[0-9]{10}" />
						</div><br>
						<div class="form-fields-agileinfo">
							<p>Comments</p>
							<textarea name="comments" placeholder=" " required=""></textarea>
						</div>
						<input type="submit" value="Send Message">
					</form>
				</div>
			</div>
		</div>
	</div>
	<div class="map-w3ls">
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.24489394979!2d71.65134307467629!3d22.719137279387617!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395941f43bb809a1%3A0x6e33e868ff687653!2sIMPERIAL%20MALL!5e0!3m2!1sen!2sin!4v1727163819531!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
		</div>
	

	<div class="container">
		<h2>Reviews </h2>
	<table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Property</th>
                                <th>Date</th>
                                <th>Comment</th>
                                <th>Rating</th>
                                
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
                                
                                </tr>
                                <?php
                            }
                            ?>


                        </tbody>
                    </table>

	</div>
	

	<!--/footer -->

	<!-- js -->
	<script type="text/javascript" src="js/jquery-2.2.3.min.js"></script>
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


	<!-- //smooth scrolling -->
	<script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>

	<?php include "footer.php" ?>

</body>

</html>