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
		
		.score{
	 background:url('img/bg13.jpeg') no-repeat;
	background-size:100% 300px;
	 box-shadow:5px 5px 20px grey;
	 border-radius:10px;
	 padding:10px 10px;
}
.score h2{
	font-weight:bold;
	font-size:26px;
	margin:5px;
}
.in h3{
	font-weight:bold;
	font-size:18px;
	margin:5px;
}
.score h4{
	font-weight:bold;
	font-size:16px;
	margin:5px;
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
	<?php
				include 'config.php';
				include 'sesssion.php';
			
				?>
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
									<li ><a href="trainingcenterhome.php">HOME</a></li>
									<li ><a href="trainingprofile.php" >VIEW PROFILE</a></li>
									<li class="active"><a href="upcoming_batches.php" >Upcoming Batch</a></li>
									
									<li ><a href="logout.php">LOGOUT</a></li>
								</ol>
							</div>
							
						</div>
					</nav>
				
				</div>
			</div>
		</div><br/><br/><br/><br/>
	<div class="container">
		<div class="row">
			
								
									<?php
						$t_id=$_GET['op'];			
					$a="select * from  training_registration where username='$username'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						$train_name=$b['name'];
						$train_id=$b['id'];
						
						
						
						
					}	
					?>					
					

							<div class="a col-sm-12">
					<div class="a4" align="center">
						<h1><strong><?php echo $train_name; ?> Upcoming Batch Enquires</strong></h1>
					</div>
			</div>
							
					<?php
					
					$score="SELECT * FROM upcoming_batches where id='$t_id'";
					$score_view=mysqli_query($connection,$score);
					while($s_v=mysqli_fetch_assoc($score_view))
					{
						$up_id=$s_v['id'];
						$up_inst_id=$s_v['inst_id'];
						$up_course_name=$s_v['course_name'];
						
						$up_description=$s_v['description'];
						$date=$s_v['date'];
					
					
					
					
					}
					?>
					<div class="col-sm-4  mar-bot">
			
				<div class="score">
					<h2 align="center"><?php echo $up_course_name; ?></h2>
					<table class="table">
						<tr>
							<th colspan="2" class="txt-prima"><span>Description : </span><?php echo $up_description; ?></th>					
						</tr>
						<tr>
							<th class="txt-prima">Start's From</th>	
							<th><?php echo $date; ?></th>						
						</tr>
						
											
					</table>
					
					
				</div>
			</div>
		
				<?php

				$exam_enq="SELECT * FROM enquiry_course where upcoming_batch_id='$up_id' and inst_id='$up_inst_id' ";
					$exam_sear=mysqli_query($connection,$exam_enq);
					while($exam_se=mysqli_fetch_assoc($exam_sear))
					{
						$upcoming_batch_id=$exam_se['upcoming_batch_id'];
						$user_id=$exam_se['user_id'];
						$inst_id=$exam_se['inst_id'];
											
				$use_sear="select * from registration_details  where id='$user_id'";
					$usr_se=mysqli_query($connection,$use_sear);
					while($usr_sear=mysqli_fetch_assoc($usr_se))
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
					<?php }} ?>			
						
					
								
							
							</div>
					
				</div>
				
						
				
			
		
			
			</div>
		</div>
	</div>
</body>
</html>