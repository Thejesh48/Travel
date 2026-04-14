<!DOCTYPE html>
<html>
<head>
	<title>Sub-Admin Registration Form</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
</head>
<body>
	<div class="panel panel-primary">
				<div class="panel panel-heading ">
					<h1 class="panel-title" align="Center">Create Sub-Admin</h1>
				</div>
				<div class="panel panel-body">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<form method="POST" action="subadmin_registrationdb.php">
					<div class="'form-group">
						<div class="col-sm-6">
							<label>Name</label>
							<input type="text" name="name" required placeholder="Enter Name" class="form-control">
						</div>
						<div class="col-sm-6">
							<label>Email</label>
							<input type="email" name="email" required placeholder="Enter  Email" class="form-control">
						</div><br/><br/><br/>
						
					</div> <br/>
					<div class="'form-group">
						<div class="col-sm-12">
							<label>Phone</label>
							<input type="text" name="phone" required placeholder="Enter  Phone Number" class="form-control">
						</div><br/><br/><br/>
					</div><br/>
					<div class="form-group">
						<div class="col-sm-6">
							<label>Username</label>
							<input type="text" name="username" required placeholder="Enter  Username" class="form-control">
						</div>
						<div class="col-sm-6">
							<label>Password</label>
							<input type="text" name="password" required placeholder="Enter  Password" class="form-control">
						</div><br/><br/><br/>
					</div>	<br/><br/>
					<div class="form-group">
						<div class="col-sm-12">
						<input type="submit" name="sub"  class="btn btn-block btn-primary">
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