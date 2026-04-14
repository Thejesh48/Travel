<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.anch{
			margin-bottom: 0px;
		}
		body{
			background-image: url('img/bg16.png');
			background-repeat:no-repeat;
			background-size:100%;


		}
		.panel{
			background-color: #ffffff94;
		}
		.panel-heading{
			margin-bottom:0px;
		}
	</style>
</head>

<body>
	<div class="container">
			<div class="row">
				<div class="col-sm-offset-2 col-sm-8">
					<nav class="navbar navbar-inverse navbar-fixed-top">
						<div class="container-fluid demo">
							<div class="navbar-header">
								<a href="index.php" class="navbar navbar-brand anch" >Competative Hub</a>
								<button class="navbar-toggle" data-toggle="collapse" data-target="#cl1">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span></button>
							</div>
							<div class="collapse navbar-collapse" id="cl1">
								<ol class="nav navbar-nav navbar-right" >
									<li class="active"><a href="index.php">HOME</a></li>
									<li ><a href="#pra"  data-toggle="modal">LOGIN</a></li>
								</ol>
							</div>
							
						</div>
					</nav>
				
				</div>
			</div>
		</div>




	<div class="container" >
		<div class="row">
			<div class="col-sm-12">
				<div id="pra" class="modal fade ">
				<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title" align="center">Login</h1>
					</div>
	<div class="modal-body">					
		<form method="POST" action="logindb.php">
					
					<label>User Name</label>
					<input type="text" name="username" placeholder="Enter username" class="form-control"><br/>
					<label>Password</label>
					<input type="text" name="password" placeholder="Enter password" class="form-control"><br/>	
					<select class="form-control " name="role">
						<option>--SELECT--</option>
						<option value="admin">ADMIN</option>
						<option value="subadmin">SUB-ADMIN</option>
						<option value="user">USER</option>
						<option value="trainingcenter">TRAINING CENTER</option>
					</select><br/><br/><br/>
					<input type="submit" name="" class="btn btn-block btn-primary">
						<br/>
					<p align="center">Create new account? &nbsp;&nbsp;&nbsp;<a href="dont.php">Sign Up</a></p>
					</div>
					</form>
					
				</div>
			</div>
		</div>
				
			</div>
			
		</div>
		

	<br/><br/><br/>
	<div class="col-sm-offset-2 col-sm-8">
	<div class="panel panel-primary">
				<div class="panel panel-heading ">
					<h1 class="panel-title" align="center">User Registration Form</h1>
				</div>
				<div class="panel panel-body">
	
				<form method="POST" action="registrationdb.php" class="form-horizontal">
					<div class="form-group">
						<div class="col-sm-6">

							<input type="text" name="name" required placeholder="Enter Your Name" class="form-control">
						</div>
						<div class="col-sm-6">
							<input type="email" name="email" required placeholder="Enter Your Email" class="form-control">
						</div><br/>
						
					</div> <br/>
					<div class="form-group">
						<div class="col-sm-6">
							<input type="text" name="phone" required placeholder="Enter Your Phone Number" class="form-control">
						</div>
						<div class="col-sm-6">
							<input type="text" name="address" required placeholder="Enter Your Address" class="form-control">
						</div><br/>
						
					</div><br/>
					<div class="form-group">
						<div class="col-sm-6">
							<select class="form-control " name="city" required>
								<option>Select Your City</option>
								<option value="Mysuru">Mysuru</option>
								<option value="Bangalore">Bangalore</option>
								<option value="Hassan">Hassan</option>
								<option value="Mandya">Mandya</option>
							</select>

						<!--	<input type="text" name="city" required placeholder="Enter Your City" class="form-control"> -->
						</div>
						<div class="col-sm-6">
							<select class="form-control " name="state" required>
								<option>Select Your State</option>
								<option value="Karnataka">Karnataka</option>
							</select>
							<!--	
							<input type="text" name="state" required placeholder="Enter Your State" class="form-control">
						-->
						</div><br/>

						
					</div><br/>
					<div class="form-group">
						<div class="col-sm-12">
							<select class="form-control " name="qualification" required>
								<option>Select Your Education Qualification</option>
								<option value="ug">Under Graduate (UG)</option>
								<option value="pg">Post Graduate(PG)</option>
							</select>
						</div>
						<!--
						<div class="col-sm-6">
							<select class="form-control " name="qualification" required>
								<option>Select Your Education Qualification</option>
								<option value="ug">Under Graduate (UG)</option>
								<option value="pg">Post Graduate(PG)</option>
							</select>
						</div>
						-->
						<br/>
					</div><br/>
					<div class="form-group">
						<div class="col-sm-6">
							<input type="text" name="username" required placeholder="Enter Your Username" class="form-control">
						</div>
						<div class="col-sm-6">
							<input type="text" name="password" required placeholder="Enter Your Password" class="form-control">
						</div><br/>
					</div>	
					<div class="form-group">
						<div class="col-sm-12">
						<input type="submit" value="Register" name="sub"  class="btn btn-block btn-primary">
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