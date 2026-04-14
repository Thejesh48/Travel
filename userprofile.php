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
			padding: 150px 0px 150px;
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
				<h1 class="title">View/Update Your Profile,</h1><h3><?php echo $username; ?></h3>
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
			<div class="col-sm-12 log">
				<div class="panel panel-primary">
				<div class="panel panel-heading ">
					<h1 class="panel-title ">Edit Details</h1>
				</div>
				<div class="panel panel-body">
					<?php
					$a="select * from registration_details  where username='$username'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						/*
						$productid=$b['productid'];
						$name=$b['name'];*/
						$id=$b['id'];
						$name=$b['name'];
						$phone=$b['phone'];
						$email=$b['email'];
						$address=$b['address'];
						$city=$b['city'];
						$state=$b['state'];
						$qualification=$b['qualification'];
					}
						/*$typeofappliance=$b['typeofappliance'];
						$productname=$b['productname'];
						$image=$b['image'];
						$problemdescription=$b['problemdescription'];
						$date=$b['date'];
						$status=$b['status'];*/
					
					?>


				<form method="POST" action="user_update.php" class="form-horizontal">
					<div class="form-group">
						<div class="col-sm-6">
							<input type="text" name="id" value="<?php echo $id ; ?>" hidden >
							<label>First Name</label>
							<input type="text" name="name" required value="<?php echo $name ; ?>" class="form-control">
						</div>
						
						<div class="col-sm-6">
							<label >Phone Number </label>
							<input type="text" name="phone" required value="<?php echo $phone ; ?>" class="form-control">
							
							
						</div>
						
						
					
					</div>
					<div class="form-group">
						
						
						<div class="col-sm-6">
							<label>E-mail</label>
							<input type="text" name="email" required value="<?php echo $email ; ?>" class="form-control">
						</div>
						<div class="col-sm-6">
							<label>Address</label>
							<input type="text" name="address" required value="<?php echo $address ; ?>" class="form-control">	
						</div>

					</div>

					<div class="form-group">
						
						
						<div class="col-sm-6">
							<label>City</label>
							<!--<input type="text" name="city" required  class="form-control">-->
							<select class="form-control " name="city" required>
								<option value="<?php echo $city ; ?>"><?php echo $city ; ?></option>
								<option value="Mysuru">Mysuru</option>
								<option value="Bangalore">Bangalore</option>
								<option value="Hassan">Hassan</option>
								<option value="Mandya">Mandya</option>
							</select>

						</div>
						<div class="col-sm-6">
							<label>State</label>
							<select class="form-control " name="state" required>
								<option value="<?php echo $state ; ?>"><?php echo $state ; ?></option>
								<option value="Karnataka">Karnataka</option>
							</select>

							<!--<input type="text" name="state" required value="<?php echo $state ; ?>" class="form-control">
						-->
							
						</div>
						
					
					</div>
					<div class="form-group">
						
						
						<div class="col-sm-12">
							<label>Qualification</label>
							<!--
							<input type="text" name="qualification" required value="<?php echo $qualification ; ?>" class="form-control">
							-->
							<select class="form-control " name="qualification" required>
								<option value="<?php echo $qualification ; ?>"><?php echo $qualification ; ?></option>
								<option value="ug">Under Graduate (UG)</option>
								<option value="pg">Post Graduate(PG)</option>
							</select>
						</div>
						
						
					
					</div>

					<div class="form-group">
						<div class="col-sm-12">
						<input type="submit"  value="Update" name="sub"  class="btn btn-block btn-primary">
						</div>
					</div>
							
					</div>
					</div>

				</form>
				
			</div>
			
		</div>
		
	</div>
	</div>
	<div style="background-color: #181818; color: white; ">
		<div class="container">
			<div class="row">
				<div class="col-sm-12" >

					<footer>
					<nav class="navbar-inverse" >
					<ul class="nav navbar-left" style="padding-top: 15px;">
						<li>2019 All Rights Resevred</li>
					</ul>
					</nav>
					</footer>

				
				</div>
				
			</div>
			
		</div>
		
	</div>





</body>
</html>