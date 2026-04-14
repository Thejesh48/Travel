<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.navbar-inverse .navbar-nav>li a.abc{
    color: #882D3C;
}
.nav{
	padding-right: 40px;
	
}
.navbar-inverse .navbar-nav>li>a{
	color: #E4E4E4;
}
.a{
	padding-right: 0px;
	padding-left: 0px;	
}
.b{
   padding-left: 30px;
  }
 .var {
    background-image: url("img/bg16.png");
    background-repeat: no-repeat;
    background-size: cover;            
    background-position: bottom center; 
    padding: 150px 0;                 
    position: relative;
    color: white;
    text-align: center;                
}
		 .var .overlay{
		 	position: absolute;
		 	top: 0;
		 	left: 0;
		 	background:rgba(24,24,24,0.75);
		 	width: 100%;
		 	height: 100%;



		 }
		 		 .nav {
    padding-right: 0px!important;
}

	
	body{
		
		background-color:rgba(150,150,150,0.4); 
		
		width: 100%;
		
	}
	.h1{
		background-color: black;
	}
	.panel-primary>.panel-heading {
    background-color: #28292c;
    border-color: #28292c;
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


	</style>
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12 a">
				<?php
				include "config.php";
				include "sesssion.php";
				?>
			</div>
			
		</div>
		
	</div>
	<header class="var">
				<div class="overlay"></div>
				<div class="container">
					<div class="row justify-content-center">
			<div class="col-sm-12 ">
				<div class="">
					<!--<span class="you">techCentrix</span>!-->
				
				<div align="center" class="center">
				<h1 class="title">Verify Student's Score</h1>
				<div class="row">
				
				<div class="mov"> 
				
				</div>
				</div>
				</div>
				</div>
			</div>
		</div>
	</header>
	
	<div class="abc">	
		<div class="container-fluid ">
		<div class="row">
			<div class="col-sm-12 a">
				
				
			</div>
			
		</div>
		
	</div>
	<?php include 'subadmin_navbar.php';?>

		
	<div class="container ">
		<div class="row"><br/><br/>
			<?php
					$score="select * from score_update  where status='pending'";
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
					
					?>
					
			<div class="col-sm-4">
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
							<th ><a href="accept_score.php?op=<?php echo $score_id; ?>" class="btn btn-success btn-block">Accept</a></th>
							<th ><a href="reject_score.php?op=<?php echo $score_id; ?>" class="btn btn-danger btn-block">Reject</a></th>
						</tr>					
					</table>
					
					
				</div>
			</div>
					<?php }} ?>
			
		</div>
		<br/><br/><br/>
	</div>
	</div>
	





</body>
</html>