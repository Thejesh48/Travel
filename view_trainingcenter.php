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
	img{
		width:100%;
		height:250px;
		border-top-right-radius:10px;
		border-top-left-radius:10px;
	}
	p{
		padding-top:10px;
		color:red;
	}
	
	.a3
	{
		background-color:white;
		padding:10px ;
		margin-bottom:25px;
	}
	
	tr td{
		padding-right:10px;
	}
	
	span{
		color:red;
	}
	.anch{
		margin-bottom: 0px;
	}

	.custom-navbar {
  background: linear-gradient(135deg, #1e1e2f, #2d2d45);
  padding: 10px 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
}

.col-lg-1, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {
    position: relative;
    min-height: 0px !important;
    padding-right: 0px !important;
    padding-left: 0px !important;
	padding-bottom:0px !important;
	
}
	</style>
</head>
<body>
	
<?php include 'admin_navbar.php'; ?>

		</div><br/><br/><br/><br/>

	
	<div class="container">
		<div class="row">

			<div class="a col-sm-12">
					<div class="a4">
						<h1><strong>Registered Training Center</strong></h1>
						</div>
					<div class="a1">


						<?php 

												include 'config.php';
												$select="select * from training_registration where status='Accepted'";
												$result=mysqli_query($connection,$select);
												if(!$result)

													{
														die(mysqli_error($connection));

													}
									else
									{
									while($fetch=mysqli_fetch_assoc($result))
											{
												
												
												$id=$fetch['id'];
												$training=$fetch['training'];
												$name=$fetch['name'];
												$image=$fetch['image'];
												$phone=$fetch['phone'];
												$address=$fetch['address'];
											
							?>
						<div class="col-sm-4" style="margin:10px;  box-shadow: 10px 4px 12px rgba(0,0,0,0.15);">
							<img src="uplod/<?php echo $image ;?>">
							<div class="a3" style="height:200px; margin-bottom:-10px;">
								<td><strong>Course Provided:  </strong> <?php echo $training;?> </td></tr>
								
								<h4><strong>Training Center Name:   </strong><?php echo $name ;?></h4>
								
								<table>
									<tr><td><span class="fa fa-phone"></span></td>
									<td><strong>Phone No:</strong> <?php echo $phone ;?>  </td></tr>
									<tr><td><span class="fa fa-map-marker"></span></td>
									<td><strong>Address:</strong> <?php echo $address ;?>  </td></tr>
								</table>
								
							</div>
						
						</div>
							<?php }} ?>
					</div>
						
		
	
			</div>
		
		</div>
	
	</div>
	<br><br>
</body>
</html>