<!doctype html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
	
		.a{
			background-image:url("girl3.jpg");
			background-size:cover;
			color:white;
			
		}
		.navbar-inverse{
			background-color:SEA;	
		}
		.b2{
			background-color:rgba(0,0,0,0.3);
		}
		.form{
			height:600px;
			padding-top:100px;
		}
		
		.d{
			color:black;
			padding-top:20px;
		}
		
		
		
		.panel-title{
			color:white;
			font-weight:bold;
			font-size:20px;
			height:30px;	
		}
		.b{
			
			padding-top:20px;
			padding-bottom:20px;
		}
		
		.c{
			
			padding-bottom:30px;
			padding-top:10px;	
		}
		
		.upsc{
			padding-top:10px;	
		}
		
		.upsc p strong{
			color:#000000;
		}
		
		.upsc p{
			color:#ffffff;
			font-weight: bold;
		}
		
		.upsc .btn1{
			width:180px;
		
		
		}
		.btn1 a{
			color: white
		}
			body{
			background-image: url('img/bg12.png');
			background-repeat:no-repeat;
			background-size:cover;
			background-attachment: fixed;


		}
		.panel{
			background-color: #ffffff94;
				color:white;
		}
		
	</style>
</head>
<body style="background:url('img/stu_material.avif') no-repeat center/cover;">

	<?php
				include "config.php";
				include "sesssion.php";
				?>
			</div>
	<?php include 'user_navbar.php';?>
			<div class="form col-sm-offset-3 col-sm-6">
				<div class="panel panel-primary">
					<div class="panel-heading ">
						<h1 class="panel-title"><span class="fa fa-book"></span> &nbsp; Upload Study Materials</h1>
					</div>
					<div class="b2 panel-body">
						<form method="POST" action="upload_materialsDB.php" enctype="multipart/form-data" class="form-horizontal">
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
					} ?>
							
								<!--<label>Name</label>-->
								<input type="text" required name="name" value="<?php echo $name; ?>" class="form-control hidden"/>
								
						<div class="form-group">
							<div>
								<div class="d col-sm-12">
								<label style="color:white">Compitative Exam's Name</label>
								
								<select id="c_name" name="c_name" class="form-control" required >
									<option value="select">SELECT</option>
									<option value="UPSC">UPSC</option>
									<option value="KPSC">KPSC</option>
									<option value="SBI">SBI</option>
									<option value="NDA">NDA</option>
								</select>
								</div>								
							</div>
						</div>
						<div class="form-group">
							<div >
								<div class="col-sm-6">
								<label>Compitative Exams on</label>
								<input type="date" name="c_date" required  class="form-control"/>
								</div>
								
								<div class="col-sm-6">
								<label>title</label>
								<input type="text" name="title"  class="form-control" required />
								</div>
							</div>
						</div>
					
					
						<div class="form-group">
							<div>
								<div class="col-sm-12">
								<label>Document Upload </label>
								<input type="file" name="image"  class="form-control" required />
								</div>
								
								

							</div>
						</div>
						
						<input type="submit" value="UPLOAD" class="btn btn-block btn-primary"/>
					</form>
					</div>
					
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid">
		<div class="row">
			<div class="b col-sm-offset-2 col-sm-8">
				<div class="panel panel-primary">
					<div class="panel-heading ">
						<h1 class="panel-title"><span class="fa fa-book"></span> &nbsp Download Study Materials</h1>
					</div>
					<div class="panel-body">
			<?php 
			include "config.php";
					
					$query="SELECT * FROM upload_details";
					$res=mysqli_query($connection, $query);
						
						while($view=mysqli_fetch_assoc($res))
						{
							$id=$view['id'];
							$name=$view['name'];
							$c_name=$view['competative_exam_name'];
							$c_date=$view['competative_exam_on'];
							$title=$view['title'];
							$file=$view['document_upload'];
							$u_date=$view['uploaded_date'];
							
													
			?>	
				<div class="c col-sm-12">
						<div class="col-sm-3">
							<div class="book">
								<img src="book.jpg" class="img-responsive" class="img_c"/>
							</div>
						</div>
						
						<div class="col-sm-9">
							<div class="upsc">
								<p><strong><?php echo $c_name; ?>: <?php echo $title; ?> </strong></p>
								<p>Upload By: <strong><?php echo $name; ?></strong></p>
								<p>Document: <strong><?php echo $file; ?></strong></p>
								<p>Uploaded date: <strong><?php echo $u_date; ?></strong></p>
								<a class="btn btn-danger btn1" download href="uplod/<?php echo $file;?>" >Download</a>
							</div>
						</div>			
				</div>	
					<?php }  ?>
				</div>	
						
			</div>		
	</div>	

</body>
</html>