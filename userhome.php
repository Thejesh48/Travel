<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		body{
			background-image:url("lap.jpg");
		
			padding-top:100px;
			padding-bottom:180px;
			background-size:100%;
			background-repeat:no-repeat;
			background-attachment: fixed;
		}
		.a1{
			text-align:center;
			padding-top:120px;
			color:white;
		}
		
		.b{
			padding-top:40px;
		}
		.b span{
			color:black;
				}
		.c{
			text-align:center;
			padding-top:40px;
		}
		.btn{
			padding-right:30px;
			padding-left:30px;
		}
		select{
			border:0px;
		}
		.anch{
			margin-bottom: 0px;
		}
		
body{
	margin:0px;
	padding: 0px;
}
.r{
	margin: 0px;
}
	</style>


</head>
<body>
<?php include 'user_navbar.php';?>




	<div class="Container" >
		<div class="row">
			<div class="col-sm-12">
				<?php
				include 'config.php';
				include 'sesssion.php';
			
				?>
			
			</div>
			
		</div>
		
	</div>
	<div class="container-fluid">
		<div class="row">
		<div class="a col-sm-12">
			<div class="a1">
				<h1><strong>Welcome,  <?php  echo $username; ?></strong></h1>
				<h3 style="margin-top:0px">Fill the fields to seek for Course</h3>
			</div>
				<form action="view_competative_Exams.php" method="POST" class="form-horizontal">
					<div class="col-sm-offset-2 col-sm-3">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-book"></i></span>
								<select type="text" name="Education_Qualificaion" required class="form-control"  >
									<option value="">-- Select Your Qualification--</option>
									<option value="Under Graduate">Under Graduate</option>
									<option value="Post Graduate">Post Graduate</option>
									<option value="12th">12th</option>
									
								</select>

						</div>
					</div>
					<div class="col-sm-3">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-book"></i></span>
							<select name="exam" required class="form-control"  >
									<option value="">-- Search for Competative Exam --</option>
									<option value="UPSC">UPSC</option>
									<option value="SSC">SSC</option>
									<option value="SBI">SBI</option>
									<option value="NDA">NDA</option>
									<option value="IBPS">IBPS</option>
								</select>

						</div>
					</div>


					<div class="form-group col-sm-3">
						<input type="submit" value="Search" class="form-control btn btn-success" />
					</div>
											
			</form>	
		</div>
		</div>
	</div>


</body>
</html>