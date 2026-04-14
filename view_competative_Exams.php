<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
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


.a{
		background-color:white;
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
		background-color:#F2F2F2;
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
		padding-top:10px;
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
				<h1 class="title">Upcoming Competative Exams</h1>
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
	<div class="container">
			<div class="row">
				<div class="col-sm-offset-2 col-sm-8">
					<nav class="navbar navbar-inverse navbar-fixed-top">
						<div class="container-fluid demo">
							<div class="navbar-header">
								<a href="index.html" class="navbar navbar-brand anch" >Competative Hub</a>
								<button class="navbar-toggle" data-toggle="collapse" data-target="#cl1">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span></button>
							</div>
							<div class="collapse navbar-collapse" id="cl1">
								<ol class="nav navbar-nav navbar-right" >
									<li ><a href="userhome.php">HOME</a></li>
									<li class="active"><a href="userprofile.php">VIEW PROFILE</a></li>
										<li><a href="update_score.php">UPDATE SCORE</a></li>
									<li><a href="upload_studymaterials.php">Upload Study material</a></li>
									<li><a href="logout.php" class="r">LOGOUT</a></li>
								</ol>
							</div>
							
						</div>
					</nav>
				
				</div>
			</div>
		</div>

		
	<div class="container ">
		<div class="row">
			<div class="col-sm-12 log">
				<div class="panel panel-primary">
				<div class="panel panel-heading ">
					<h1 class="panel-title ">Competative Exams</h1>
				</div>
				<div class="panel panel-body">
					<div class="col-sm-12">
				<?php  
				include "config.php";
				$exam=$_POST['exam'];
				$Qualificaion=$_POST['Education_Qualificaion'];


				$query="SELECT * FROM exam where Conductiong_Authority='$exam' and minimum_Qualification='$Qualificaion'";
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
						<h4 class="BOLD"><?php echo $Conductiong_Authority; ?> (<?php echo $Exam_name; ?>)</h4>
						<p><span><strong>Minimum Qualification : </strong></span><?php echo $minimum_Qualification; ?></p>
						<p class="BOLD"><span> <strong> Last Date to apply : </strong></span><?php echo $Last_date; ?></p>
						<p><span><strong>No of posts : </strong></span> <?php echo $posts; ?></p>
					</div>
					<div class="col-sm-3 e ">
						<a href="<?php echo $Reg_url; ?>" target="_blank" class="btn btn-danger btn-block">Apply Now</a><br/>
						<a href="search_training_center.php?op=<?php echo $Conductiong_Authority;?>" class="btn btn-success btn-block" >Search For Training Center</a>
						
					</div>

				</div>
			</div>
								<?php } ?>
			</div>
				
			</div>
			
		</div>
		
	</div>
	</div>
	




</body>
</html>