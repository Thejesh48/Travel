<!doctype html>
<html>
<head>
	<title>Competative_Exam</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.b{
			background-color:#F2F2F2;
			padding-top:20px;
			padding-bottom:20px;
		}
		
		.c{
			background-color:#FFFFFF;
			padding-bottom:30px;
			padding-top:10px;	
		}
		
		.upsc{
			padding-top:10px;	
		}
		
		.upsc p strong{
			color:#8089A6;
		}
		
		.upsc p{
			color:#B0A6AE;
		}
		
		.upsc .btn1{
			width:180px;
		
		
		}
	</style>
</head>
<body>
<div class="container-fluid">
		<div class="row">
			<div class="b col-sm-12">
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
				<div class="c col-sm-offset-3 col-sm-7">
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
								<button type="button" class="btn btn-danger btn1"><a href="uplod/<?php echo $file;?>">Download</a></button>
							</div>
						</div>			
				</div>	
					<?php }  ?>
				</div>	
						
			</div>		
	</div>	
</body>
</html>