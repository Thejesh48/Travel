<!DOCTYPE html>
<html>
<head>
	<title>Competative Exams</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"></link>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<style type="text/css">
		body{
			background-image:url('trainingCenter.jpg');
			width: 100%;
			height: 500px;
			background-size: cover;
			background-repeat: no-repeat;
		}
		.a h2{
			color: white;
		}
		.b h2{
			color: white;
		}
		.a{
			margin-top: 100px;
		}
		.b{
			margin-top: 85px;
		}
	</style>
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<?php

				include "config.php";
				?>
			<div class="col-sm-12 ">
			<div class="col-sm-6 a">
				<div align="center">
					<a href="registration.php"><img src="user.png" class="img-responsive" width="50%">
					<h2><strong>User</strong></h2></a>
				</div>
			</div>
			<div class="col-sm-6 b">
				<div align="center">
					<a href="training_registration.php"><img src="donor.png" class="img-responsive" width="50%">
					<h2><strong>Training Center</strong></h2></a>
				</div>
			</div>
		</div>
		</div>
	</div>
</body>
</html>