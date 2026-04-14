<!doctype html>
<html>
<head>
	<title>template1</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.a{
		background-color:#F2F2F2;
		padding-top:15px;
		padding-bottom:15px;
		}
		.ICON{
		font-size:60px;
		color:gray;
		border: 1px solid gray;
		padding:5px 2px 3px 11px;
		}
		.b{
		background-color:white;
		padding:20px 10px 130px 10px; 
		}
		.c{
		padding-right:0px;
		padding-top:15px;
		}
		.d{
		padding-left:0px;
		}
		.BOLD{
		font-weight:bold;		
		}
		.d p span{
		color:gray;
		}
		.d h4{
		color:#5F678C;
		}
		.e{
		position:relative;
		}
		.BUTT{
		position:absolute;
		top:40px;
		}
	</style>
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-offset-2 col-sm-8">
				<?php  
				include "config.php";
	
				$query="SELECT * FROM exam";
				$res=mysqli_query($connection, $query);
				
					while($view=mysqli_fetch_assoc($res))
					{
						$id=$view['id'];
						$Exam_name=$view['Exam_name'];
						$Conductiong_Authority=$view['Conductiong_Authority'];
						$minimum_Qualification=$view['minimum_Qualification'];
						$posts=$view['posts'];
						$Last_date=$view['Last_date'];
						$Reg_url=$view['Reg_url'];
						
				?>
			<div class="col-sm-12 a">
				<div class="b">
					<div class="col-sm-2 c ">
						<span class="fa fa-edit ICON"></span>
					</div>
				
					<div class="col-sm-7 d ">
						<h4 class="BOLD"><?php echo $Conductiong_Authority; ?>(<?php echo $Exam_name; ?>)</h4>
						<p><span>Minimum Qualification: </span><?php echo $minimum_Qualification; ?></p>
						<p class="BOLD"><span>Last Date to apply :</span><?php echo $Last_date; ?></p>
						<p><span>No of posts:</span> <?php echo $posts; ?></p>
					</div>
					<div class="col-sm-2 e ">
						<a href="<?php echo $Reg_url; ?>"><button class="btn btn-danger BUTT">Apply Now</button></a>
					</div>

				</div>
			</div>
								<?php } ?>
			</div>
		</div>
	</div>
</body>
</html>
								
									
								