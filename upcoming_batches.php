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

	</style>
</head>
<body>
	<?php
				include 'config.php';
				include 'sesssion.php';
			
				?>
	<?php include 'tc_navbar.php';?>
	<br/><br/><br/><br/>
	<div class="container">
		<div class="row">
			<div class="col-sm-offset-3 col-sm-6">
			<form method="POST" action="upload_batch_db.php" class="form-vertical">
				
				<div class="panel panel-primary">
					<div class="panel-heading" >
						<h1  class="panel-title" >Upload Upcoming Batch Details</h1>
					</div>
						
							<div class="panel-body" style="background-color:white;">
								<form method="POST" action="upload_batch_db.php" class="form-horizontal">
						
									
									<?php
					$a="select * from  training_registration where username='$username'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						/*
						$productid=$b['productid'];
						$name=$b['name'];*/
						$ins_id=$b['id'];
						
					}	
					?>					
								<div class="form-group">
								<label>Course Name</label>
								<input type="text" name="institute_id" value="<?php echo $ins_id; ?>" required class="form-control hidden"/>
								
									<input type="text" name="course_name" required class="form-control"/>
								</div>
								<div class="form-group">
								<label>Conducting Authority</label>
								<select type="text" name="Conducting_Authority" required class="form-control"  >
									<option value="">-- Select --</option>
									<option value="UPSC">UPSC</option>
									<option value="SSC">SSC</option>
									<option value="SBI">SBI</option>
									<option value="NDA">NDA</option>
									<option value="IBPS">IBPS</option>
								</select>
								</div>
								

								<div class="form-group">
										<label>Description</label>
										<textarea  name="description" required class="form-control"> </textarea>
								</div>
								<div class="form-group">
									<label>Starts on</label>
									<input type="date" name="starts" required class="form-control"/>
								</div>
								<div class="form-group">
									<input type="submit" value="Upload" class="btn btn-block btn-primary"/>
								</div>
					</form>

							</div>
						</div>
						
						
						
						
					
							</div>	
							<div class="a col-sm-12">
					<div class="a4" align="center">
						<h1><strong>Upcoming Batch Details</strong></h1>
					</div>
			</div>
							
								<?php
								$a="select * from  training_registration where username='$username'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						
						$t_id=$b['id'];
						$t_name=$b['name'];
				
		
					$score="SELECT * FROM upcoming_batches where inst_id='$t_id'";
					$score_view=mysqli_query($connection,$score);
					while($s_v=mysqli_fetch_assoc($score_view))
					{
						$up_id=$s_v['id'];
						$up_inst_id=$s_v['inst_id'];
						$up_course_name=$s_v['course_name'];
						
						$up_description=$s_v['description'];
						$date=$s_v['date'];
						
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
						<tr>
							<th class="txt-prima" colspan="2"><a href="view_enquiry.php?op=<?php echo $up_id;?>" class="btn btn-block btn-primary">View Enquiry</a></th>
						</tr>
											
					</table>
					
					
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