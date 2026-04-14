<!doctype html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet"  href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<style>
		.anch{
			margin-bottom: 0px;
		}
		tr th{
	font-weight:bold;
	font-size:16px;
}
.txt-prima{
	color:dodgerblue;
	font-weight:800px;
}
.mar-bot{
	margin-bottom:20px;
}
.txt-prima span{
	color:black;
	font-weight:bold;
}
.txt-prima .btn-primary{
	background-color:#337ab78c;
	font-weight:bold;
}
.txt-prima1{
	color:#000000;
}

.score1{
	background-color:rgba(255,255,255,0.4);
	 box-shadow:5px 5px 20px grey;
	 border-radius:10px;
	 padding:10px 10px;
}
.score1 h2{
	font-weight:bold;
	font-size:26px;
	margin:5px;
}

.score1 h4{
	font-weight:bold;
	font-size:16px;
	margin:5px;
}

	</style>
</head>
<body>

<?php include 'admin_navbar.php'; ?>
	<!-- <div class="container">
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
								
									<li ><a href="exam_details.php">Upload Upcomming Exams</a></li>
									<li ><a href="latest_course_march5.php">View Training Center</a></li>
									<li><a href="create_sub_admin.php">Create Sub admin</a></li>
									<li class=""><a href="admin_view_highest_score.php">View Top Scorers</a></li>
									
									<li class="dropdown" ><a href="#" data-toggle="dropdown">View Registered<span class="caret"></span></a>
						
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
		</div>
		 -->
		<br/><br/><br/><br/>

	
	<div class="container">
		<div class="row">
			<div class="a col-sm-12">
					<div class="a4" align="center">
						<h1><strong>Registered Users</strong></h1><br/>
					</div>
			</div>

					<?php
					
						include 'config.php';

											
											$select="select * from registration_details";
											$result=mysqli_query($connection,$select);
										
												while($usr_sear=mysqli_fetch_assoc($result))
											{
											$t_id=$usr_sear['id'];
											$t_name=$usr_sear['name'];
											$t_email=$usr_sear['email'];
											$t_phone=$usr_sear['phone'];
											$t_address=$usr_sear['address'];
											$t_city=$usr_sear['city'];
											$t_state=$usr_sear['state'];
											$t_qualification=$usr_sear['qualification'];
						?>																														
				<div class="col-sm-4  mar-bot">
			
					<div class="score1">
						<div class="score1">
						<div align="center">
							<img src="user.png" class="img-rounded" width="30%" />
						</div>
						<h2 align="center" style="text-transform:capitalize;"><?php echo $t_name; ?></h2>
						<div align="center">
						<table class="table">
							<tr>
								<th class="txt-prima1">Qualification</th>	
								<th><?php echo $t_qualification; ?></th>	
							</tr>
							<tr>
								<th class="txt-prima1">Mail</th>	
								<th><?php echo $t_email; ?></th>	
							</tr>
							<tr>
								<th class="txt-prima1">Contact</th>	
								<th><?php echo $t_phone; ?></th>
							</tr>
							<tr >
								<th colspan="2"><span  class="txt-prima1">Address : </span><?php echo $t_address; ?></th>					
							</tr>
							<tr>
								<th class="txt-prima1">City</th>	
								<th><?php echo $t_city; ?></th>	
							</tr>
							<tr>
								<th class="txt-prima1">State</th>	
								<th><?php echo $t_state; ?></th>
							</tr>
							
				
						</table>
						</div>
						</div>
						
					</div>
				</div>

											
								
						<?php } ?>

			</div>
		</div>
	</div>
</div>
</body>
</html>
	