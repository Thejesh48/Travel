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
	.anch{
			margin-bottom: 0px;
		}
.score{
	 background:url('img/exam.jfif') no-repeat;
	 background-size:cover;
	 box-shadow:5px 5px 20px grey;
	 border-radius:10px;
	 padding:5px 10px;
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
									<li class=""><a href="latest_course_march5.php">View Training Center</a></li>
									<li ><a href="create_sub_admin.php">Create Sub admin</a></li>
									<li class="active"><a href="admin_view_highest_score.php">View Top Scorers</a></li>
									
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
		<br/><br/>

	<div class="container">
		<div class="row">

			<div class="a col-sm-12">
					<div class="a4">
						<h1><strong>Top Scoreers in Competative Exams</strong></h1>
					</div>
			</div>
			<br/><br/>
			<?php
			include 'config.php';
			include 'sesssion.php';
					$score="SELECT * FROM score_update where status='accepted' ORDER BY rank_earned asc ";
					$score_view=mysqli_query($connection,$score);
					while($s_v=mysqli_fetch_assoc($score_view))
					{
						$score_id=$s_v['id'];
						$student_id=$s_v['student_id'];
						$competative_exam_name=$s_v['competative_exam_name'];
						$stud_reg_no=$s_v['stud_reg_no'];
						$rank_earned=$s_v['rank_earned'];
						$month=$s_v['month'];
						$year=$s_v['year'];
						$uploaded_date=$s_v['uploaded_date'];
						$status=$s_v['status'];
					
					$sear_user="select * from registration_details  where id='$student_id'";
					$sear_u=mysqli_query($connection,$sear_user);
					while($s_u=mysqli_fetch_assoc($sear_u))
					{
						$u_id=$s_u['id'];
						$search_user=$s_u['name'];
						$qualification=$s_u['qualification'];
						$email=$s_u['email'];
						
					
					?>
					
			<div class="col-sm-4 mar-bot">
				<div class="score">
					<h2 align="center">IBPS</h2>
					<table class="table">
						<tr>
							<th class="txt-prima">Name</th>
							<th><?php echo $search_user; ?></th>						
						</tr>
						<tr>
							<th class="txt-prima">Qualification</th>	
							<th><?php echo $qualification; ?></th>						
						</tr>
						<tr>
							<th class="txt-prima">Email</th>	
							<th><?php echo $email; ?></th>						
						</tr>
						
						<tr>
							<th class="txt-prima">Reg No</th>
							<th><?php echo $stud_reg_no;?></th>
						</tr>
						<tr>
							<th class="txt-prima">Rank Earned</th>
							<th><?php echo $rank_earned; ?></th>
						</tr>
						<tr>
							<th class="txt-prima">Month & Year</th>
							<th><?php echo $month;?>, <?php echo $year; ?></th>
						</tr>
						<tr>
							<th class="txt-prima">Uploaded On</th>
							<th><?php echo $uploaded_date; ?></th>
						</tr>
						<tr>
							<th class="txt-prima">Status</th>
							<th><?php echo $status; ?></th>
						</tr>
						
											
					</table>
					
					
				</div>
			</div>
			<?php }} ?>
		
		</div>
	
	</div>
</body>
</html>











