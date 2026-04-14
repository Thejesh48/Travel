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
		.score h4{
	font-weight:bold;
	font-size:16px;
	margin:5px;
}
.score h2{
	font-weight:bold;
	font-size:28px;
}
.score1{
	padding:10px;
	background-color:white;
}
tr th{
	font-weight:bold;
	font-size:16px;
}
.txt-prima{
	color:dodgerblue;
	font-weight:800px;
}
.mar-bot{
	margin-bottom:20px;
	margin-top:20px;
}

.txt-prima span{
	color:black;
	font-weight:bold;
}
.txt-prima .btn-primary{
	background-color:#337ab78c;
	font-weight:bold;
}
body{
	background-color:rgba(150,150,150,0.4); 
}

.score{

	 box-shadow:5px 5px 20px grey;
	 border-radius:10px;
	 padding:10px 10px;
}
.score2{
	 background:url('img/bg13.jpeg') no-repeat;
	background-size:100% 300px;
	 box-shadow:5px 5px 20px grey;
	 border-radius:10px;
	 padding:10px 10px;
}

		 
	</style>
</head>
<body>

	<?php
				include "config.php";
				include "sesssion.php";
							$catg=$_GET['op'];
				?>
	<header class="var">
				<div class="overlay"></div>
				<div class="container">
					<div class="row justify-content-center">
			<div class="col-sm-12 ">
				<div class="">
					<!--<span class="you">techCentrix</span>!-->
				
				<div align="center" class="center">
				<h1 class="title">Upcoming Batches</h1>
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
									<li class="active"><a href="userhome.php">HOME</a></li>
									<li ><a href="userprofile.php">VIEW PROFILE</a></li>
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
			<?php
					$a="select * from  training_registration where id='$catg'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						
						$t_id=$b['id'];
						$t_name=$b['name'];
						$t_email=$b['email'];
						$t_phone=$b['phone'];
						$t_address=$b['address'];
						$t_city=$b['city'];
						$t_state=$b['state'];
						$t_image=$b['image'];
					}
				
					?>
					<div class="col-sm-4  mar-bot">
			
					<div class="score">
						<div class="score1">
						<div align="center">
							<img src="uplod/<?php echo $t_image ;?>" class="img-rounded" width="100%" />
						</div>
						<h2 align="center" style="text-transform:capitalize;"><?php echo $t_name; ?></h2>
						<div align="center">
						<table class="table">
							<tr>
								<th colspan="2"><?php echo $t_email; ?></th>
								<th colspan="2"><?php echo $t_phone; ?></th>
							</tr>
							
							<tr align="center">
								<th colspan="4" class="txt-prima"><span>Address : </span><?php echo $t_address; ?></th>					
							</tr>
							<tr>
								<th class="txt-prima">City</th>	
								<th><?php echo $t_city; ?></th>	
								<th class="txt-prima">State</th>	
								<th><?php echo $t_state; ?></th>
							</tr>
				
						</table>
						</div>
						</div>
						
					</div>
				</div>
		
		

								<?php
								$a="select * from  training_registration where id='$catg'";
					$result=mysqli_query($connection,$a);
					while($b=mysqli_fetch_assoc($result))
					{
						
							$t_id=$b['id'];
						$t_name=$b['name'];
						$t_email=$b['email'];
						$t_phone=$b['phone'];
						$t_address=$b['address'];
						$t_city=$b['city'];
						$t_state=$b['state'];
						$t_image=$b['image'];
		
					$score="SELECT * FROM upcoming_batches where inst_id='$t_id'";
					$score_view=mysqli_query($connection,$score);
					while($s_v=mysqli_fetch_assoc($score_view))
					{
						$up_id=$s_v['id'];
						$up_inst_id=$s_v['inst_id'];
						$up_course_name=$s_v['course_name'];
						
						$up_description=$s_v['description'];
						$date=$s_v['date'];
						
					
					
					
				$user="select * from registration_details  where username='$username'";
					$search_user=mysqli_query($connection,$user);
					while($s_u=mysqli_fetch_assoc($search_user))
					{
						
						$use_id=$s_u['id'];
					?>
					<div class="col-sm-4  mar-bot">
			
				<div class="score2">
					<h2 align="center"><?php echo $up_course_name; ?></h2>
					<table class="table">
						<tr>
							<th colspan="2" class="txt-prima"><span>Description : </span><?php echo $up_description; ?></th>					
						</tr>
						<tr>
							<th class="txt-prima">Start's From</th>	
							<th><?php echo $date; ?></th>						
						</tr>
						<tr>
						<form method="POST" action="send_enq.php">
							<input type="text" class="hidden" name="upcoming_batch_id" value="<?php echo $up_id; ?>" />
							<input type="text" class="hidden"  name="user_id" value="<?php echo $use_id; ?>" />
							<input type="text"  class="hidden" name="inst_id" value="<?php echo $t_id; ?>" />
							<th class="txt-prima" colspan="2"><input type="submit" class="btn btn-block btn-primary" value="Send My Request" /></th>
						</form>
					</tr>
											
					</table>
					
					
				</div>
			</div>
					<?php }}} ?>
								
				
		
		</div>
	




</body>
</html>