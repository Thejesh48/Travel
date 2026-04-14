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
									
									<li ><a href="exam_details.php">Upload Upcoming Exams</a></li>
									<li ><a href="latest_course_march5.php">View Training Center</a></li>
									<li class="active"><a href="create_sub_admin.php">Create Sub admin</a></li>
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

		<?php include 'admin_navbar.php'; ?>
		<br/><br/><br/><br/>
	<div class="container">
		<div class="row">
			<div class="col-sm-offset-1 col-sm-6">

				
				<div class="panel panel-primary">
					<div class="panel-heading" >
						<h1  class="panel-title" >Create Sub Admin</h1>
					</div>
						
							<div class="panel-body" style="background-color:white;">
					<form method="POST" action="subadmin_registrationdb.php">
					<div class="'form-group">
						<div class="col-sm-6">
							<label>Name</label>
							<input type="text" name="name" required placeholder="Enter Name" class="form-control">
						</div>
						<div class="col-sm-6">
							<label>Email</label>
							<input type="email" name="email" required placeholder="Enter  Email" class="form-control">
						</div><br/><br/><br/>
						
					</div> <br/>
					<div class="'form-group">
						<div class="col-sm-12">
							<label>Phone</label>
							<input type="text" name="phone" required placeholder="Enter  Phone Number" class="form-control">
						</div><br/><br/><br/>
					</div><br/>
					<div class="form-group">
						<div class="col-sm-6">
							<label>Username</label>
							<input type="text" name="username" required placeholder="Enter  Username" class="form-control">
						</div>
						<div class="col-sm-6">
							<label>Password</label>
							<input type="text" name="password" required placeholder="Enter  Password" class="form-control">
						</div><br/><br/><br/>
					</div>	
					<div class="form-group">
						<div class="col-sm-12">
						<input type="submit" value="Create Now" name="sub"  class="btn btn-block btn-primary">
						</div>
					</div>
					
				</form>

								
							</div>	
					
				</div>
				
						
				
			
		</div>
		<div class="col-sm-4">

				
				<div class="panel panel-primary">
					<div class="panel-heading" >
						<h1  class="panel-title" >Create Sub Admin</h1>
					</div>
						
							<div class="panel-body" style="background-color:white;">
								<table class="table table-striped">
									<thead>
										<tr>
											<th>Name</th>
											<th>Email</th>
											<th>Phone Num</th>
										</tr>
									</thead>
									<tbody>
											<?php 

												include 'config.php';
												$select="select * from subadmin_registration";
												$result=mysqli_query($connection,$select);
												if(!$result)

													{
														die(mysqli_error($connection));

													}
									else
									{
									while($fetch=mysqli_fetch_assoc($result))
											{
												
												
												$id=$fetch['id'];
												$name=$fetch['name'];
												$email=$fetch['email'];
												$phone=$fetch['phone'];
							?>

										<tr>
											<td><?php echo $name; ?></td>
											<td><?php echo $email; ?></td>
											<td><?php echo $phone; ?></td>
										</tr>
									<?php } } ?>
									</tbody>
								</table>

								
							</div>	
					
				</div>
				
						
				
			
		</div>
		</div>
	</div>
</body>
</html>