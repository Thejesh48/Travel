<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.anch{
			margin: 0px;
		}
		.h1{
			text-align: center;
		}

	</style>
</head>
<body>
	<div class="container">
			<div class="row">
				<div class="col-sm-offset-2 col-sm-8">
					<nav class="navbar navbar-inverse navbar-fixed-top">
						<div class="container-fluid">
							<div class="navbar-header">
								<a href="index.php" class="navbar navbar-brand anch" >Competative Hub</a>
								<button class="navbar-toggle" data-toggle="collapse" data-target="#cl1">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span></button>
							</div>
							<div class="collapse navbar-collapse" id="cl1">
								<ol class="nav navbar-nav navbar-right" >
									<li class="active"><a href="adminhome.php">HOME</a></li>
									<li ><a href="exam_details.php">Upload Upcomming Exams</a></li>
									<li ><a href="latest_course_march5.php">View Training Center</a></li>
									<li ><a href="create_sub_admin.php">Create Sub admin</a></li>
									<li class=""><a href="admin_view_highest_score.php">View Top Scorers</a></li>
									
									<li class="dropdown"><a href="#" data-toggle="dropdown">View Registered<span class="caret"></span></a>
						
										<ul class="dropdown-menu">
											<li><a href="view_trainingcenter.php">Training Center</a></li>						
											<li><a href="registration_details.php" >Users</a></li>
										
										</ul>
									</li>
									<li ><a href="logout.php">LOGOUT</a></li>
								</ol>
							</div>
							
						</div>
					</nav>
				
				</div>
			</div>
		</div><br/><br/>

	<div class="container">
		<div class="row">
			<div class="col-sm-12 ">
				<?php
				include 'config.php';
				include 'sesssion.php';
			
				?>
				<h1 class="h1">Welcome <?php  echo $username; ?></h1>
				
			</div>
			
		</div>
		
	</div>

</body>
</html>