<!doctype html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
	
	body{
		background-color:#EAEAEA;
	}
	
	.a4{
		padding-left:20px;
		padding-bottom:20px;
		text-align:center;
	}
	.a4 h4{
		padding-bottom:40px;
	}
	img{
		width:100%;
		height:250px;
		border-top-right-radius:10px;
		border-top-left-radius:10px;
	}
	p{
		padding-top:10px;
		color:red;
	}
	
	.a3{
		background-color:white;
		padding-left:10px;
		padding-bottom:40px;
		margin-bottom:25px;
	}
	
	tr td{
		padding-right:10px;
	}
	
	span{
		color:red;
	}
	.a3 h4{
		color: red;
	}
	.anch{
		margin-bottom: 0px;
	}
	.marg{
		margin-top: 20px;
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
									
									<li ><a href="exam_details.php">Upload Upcomming Exams</a></li>
									<li class="active"><a href="latest_course_march5.php">View Training Center</a></li>
									<li ><a href="create_sub_admin.php">Create Sub admin</a></li>
									<li ><a href="admin_view_highest_score.php">View Top Scorers</a></li>
									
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
		 --><?php include 'admin_navbar.php'; ?>
		<br/><br/>

	<div class="container">
		<div class="row">

			<div class="a col-sm-12">
					<div class="a4">
						<h1><strong>Training Center Registration Application</strong></h1>
					</div>
					<div class="a1">


						<?php 

												include 'config.php';
												$select="select * from training_registration where status='pending'";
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
												$training=$fetch['training'];
												$name=$fetch['name'];
												$image=$fetch['image'];
												$phone=$fetch['phone'];
												$address=$fetch['address'];
											
							?>
						<div class="col-sm-4">
							<img src="uplod/<?php echo $image; ?>">
							<div class="a3">
								<p style="font-weight:bold;">Training Provided : <strong style="color: black"><?php echo $training;?></strong></p>
								<h4 style="font-weight:bold;text-align:center">Center Name : <strong style="color: black"><?php echo $name ;?></strong></h4>
								
								<table>
									<tr><td><span class="fa fa-phone"></span></td>
									<td><strong>Phone No:</strong> <?php echo $phone ;?>  </td></tr>
									<tr><td><span class="fa fa-map-marker"></span></td>
									<td style="text-transform:capitalize;"><strong>Address:</strong> <?php echo $address ;?>  </td></tr>
								</table>
								<div class="marg">
								<div class="col-sm-6">
								<a href="accept.php?push=<?php echo "$id" ?>" class="btn btn-success btn-block" >Accept</a>
								</div>
									<div class="col-sm-6">
									<a href="reject.php?push=<?php echo "$id" ?>" class="btn btn-danger btn-block" >Reject</a>
									</div>
							</div>
						</div>
						
						</div>
							<?php }} ?>
					</div>
						
		
	
			</div>
		
		</div>
	
	</div>
</body>
</html>