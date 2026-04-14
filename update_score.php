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
  .var{
		 	background-image: url("img/bg16.png");
			background-repeat: no-repeat;
			background-size:100%;
			background-position: center;
			padding: 100px 0px 100px;
			position: relative;
			color: white; 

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

		 .log{
  		padding:50px;
  		
	}	
	.abc{
		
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
				<h1 class="title">View / Update Score,</h1><h3><?php echo $username; ?></h3>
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
	<?php include 'user_navbar.php';?>

		
	<div class="container ">
		<div class="row">
			
					<?php
					$a="select * from registration_details  where username='$username'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						$id=$b['id'];
						$name=$b['name'];
						$phone=$b['phone'];
						$email=$b['email'];
						$address=$b['address'];
						$city=$b['city'];
						$state=$b['state'];
						$qualification=$b['qualification'];
					}
					?>

				
			</div>
			<div class="col-sm-12">
				<div class="panel panel-primary">
				<div class="panel panel-heading ">
					<h1 class="panel-title ">My Competative Exam Scores</h1>
				</div>
				<div class="panel panel-body">
					
					<table class="table table-striped">
						<thead>
							<tr>
								<th>Competative Exam Name</th>
								<th>Reg No</th>
								<th>Score Earned</th>
								<th>Month</th>
								<th>Year</th>
								<th>Uploaded On</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody>
						<?php
					$score="select * from score_update  where student_id='$id'";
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
						
					?>
							<tr>
								<td><?php echo $competative_exam_name; ?></td>
								<td><?php echo $stud_reg_no; ?></td>
								<td><?php echo $rank_earned; ?></td>
								<td><?php echo $month; ?></td>
								<td><?php echo $year; ?></td>
								<td><?php echo $uploaded_date; ?></td>
								<td><span class="label label-primary"><?php echo $status; ?></span></td>
							</tr>
					<?php } ?>	
						</tbody>

					</table>
			<button type="button" name="sub" data-toggle="collapse" data-target="#update_score"  class="btn btn-block btn-primary">Upload My Score </button>
					
			<div class="collapse" id="update_score">
			<br/><br/><br/>
				<div class="bg-primary">
					<h1 class="panel-title" style="padding:10px;">Upload My Competative Exam Scores</h1>
				</div>
				<div class="panel panel-body">
				<form method="POST" action="score_update.php" class="form-horizontal">
					<div class="form-group">
							<div class="col-sm-12">
							<label>Choose Competative Exam Name</label>
						
						<input type="text" name="stud_id" required value="<?php echo $id ; ?>" class="form-control hidden">
						
								<select name="exam_name" required class="form-control"  >
									<option value="">-- Search for Competative Exam --</option>
									<option value="UPSC">UPSC</option>
									<option value="SSC">SSC</option>
									<option value="SBI">SBI</option>
									<option value="NDA">NDA</option>
									<option value="IBPS">IBPS</option>
								</select>
						</div>
						</div>
						<div class="form-group">
						<div class="col-sm-6">

							<label>Reg No</label>
							<input type="text" name="stud_reg" required  class="form-control">
						</div>
						
						<div class="col-sm-6">
							<label >Rank Earned</label>
							<input type="number" name="rank_e" required  class="form-control">
							
						</div>
					</div>
					<div class="form-group">
						
						
						<div class="col-sm-6">
							<label>Choose Month</label>
							<select name="month" required class="form-control"  >
								<option value="">-- Select --</option>
								<option value="January">January</option>
								<option value="February">February</option>
								<option value="March">March</option>
								<option value="April">April</option>
								<option value="May">May</option>
								<option value="June">June</option>
								<option value="July">July</option>
								<option value="August">August</option>
								<option value="September">September</option>
								<option value="October">October</option>
								<option value="November">November</option>
								<option value="Deccember">Deccember</option>
							</select>
						</div>
						<div class="col-sm-6">
							<label>Choose Year</label>
							<select name="year" required class="form-control"  >
								<option value="">-- Select --</option>
								<option value="2017-18">2017-18</option>
								<option value="2018-19">2018-19</option>
								<option value="2019-20">2019-20</option>
								<option value="2020-21">2020-21</option>
							</select>
						</div>

					</div>

					
					

					<div class="form-group">
						<div class="col-sm-offset-3 col-sm-6">
						<input type="submit"  value="Update My Score" name="sub"  class="btn btn-block btn-success">
						</div>
					</div>
							
					</div>
				</div>	
					</div>

				</form>	
			</div>
				
			</div>
			
		</div>
		
	</div>
	</div>





</body>
</html>