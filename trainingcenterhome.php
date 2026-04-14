<!DOCTYPE html>
<html>
<head>
	<title>Training Center After Login</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.anch{
			margin-bottom: 0px;
		}
		.h1{
			text-align: center;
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
<?php include 'tc_navbar.php';?>



	<br/><br/>
	
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<?php
				include 'config.php';
				include 'sesssion.php';
			
				?><br><br>
				<h1 class="h1">Welcome <?php  echo $username; ?></h1>
				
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
							<th class="txt-prima" colspan="2"><a href="#" class="btn btn-block btn-primary">View Enquiry</a></th>
						</tr>
											
					</table>
					
					
				</div>
			</div>
			<?php }} ?>
							
		</div>
		
	</div>

</body>
</html>