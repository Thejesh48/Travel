<!doctype html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<style>
		.submit{
			text-align:center;
		}
		.anch{
			margin-bottom: 0px;
		}
		body{
			background-image: url('img/bg15.jpg');
			background-repeat: no-repeat;
			background-size: cover;

		}
		.panel{
			background-color: #ffffff94;
		}
		
	</style>
</head>
<body>
	<?php
				include 'config.php';
				include 'sesssion.php';
			
				?>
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
									
									<li class="active"><a href="exam_details.php">Upload Upcoming Exams</a></li>
									<li ><a href="latest_course_march5.php">View Training Center</a></li>
									<li ><a href="create_sub_admin.php">Create Sub admin</a></li>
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
		</div> -->
		<br/><br/><br/><br/>
	<div class="container">
		<div class="row">
			<div class="col-sm-offset-3 col-sm-6">
			<form method="POST" action="insert_db.php" class="form-vertical">
				
				<div class="panel panel-primary">
					<div class="panel-heading" >
						<h1  class="panel-title" >Upload Upcoming Exams Details</h1>
					</div>
						
							<div class="panel-body"  style="background-color:white;">
								<div class="form-group">
										<label>Competative Exam Name</label>
										<input type="text" name="examname"  required class="form-control"/>
								</div>
								
								<label>Conducting Authority</label>
								<select type="text" name="Conducting_Authority" required class="form-control"  >
									<option value="">-- Select --</option>
									<option value="UPSC">UPSC</option>
									<option value="SSC">SSC</option>
									<option value="SBI">SBI</option>
									<option value="NDA">NDA</option>
									<option value="IBPS">IBPS</option>
								</select>
								
								<label>Minium Education qualification</label>
								<select type="text" name="Education_Qualificaion" required class="form-control"  >
									<option value="">-- Select --</option>
									<option value="Under Graduate">Under Graduate</option>
									<option value="Post Graduate">Post Graduate</option>
									<option value="12th">12th</option>
									
								</select>
								
								<div class="form-group">
									<label>posts</label>
									<textarea  rows="5" cols="25" placeholder="address" name="posts" class="form-control"> </textarea>
								</div>
								
								<div class="form-group">
									<label>Last date to apply</label>
									<input type="date" name="Last_date" required class="form-control" />
								</div>
								
								<div class="form-group">
									<label>registration URL</label>
									<input type="text" name="link" required class="form-control" />
								</div>
								<div class="submit">
							<input type="submit" value="Upload" class="btn btn-primary btn-block "/>
						</div>
							</div>	
					
				</div>
				
						
				
			
		
				</form>
			</div>
		</div>
	</div>
</body>
</html>