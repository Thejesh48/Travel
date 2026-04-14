
<!doctype html>
<html>
<head>
	<title>Login_View</title>
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<script src="js/jquery.min.js"> </script>
	<script src="js/bootstrap.min.js"> </script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		
		
		.b2{
			background-color:rgba(0,0,0,0.2);
		}
		.form{
			height:600px;
			padding-top:60px;
		}
		.panel{
			background-color:dodgerblue;
			height:50px;
			
		}
		.panel-title{
			color:white;
			font-weight:bold;
			font-size:20px;
			height:30px;
			
		}
		
	</style>
</head>
<body>
	<div class="a container-fluid">
		<div class="col-sm-offset-2 col-sm-6">
		<div class="row">		
			<table class="table table-striped">
				<tr>
					<th>Id</th>
					<th>Exam name</th>
					<th>Conducting Authority</th>
					<th>Minimum qualification</th>
					<th>Posts</th>
					<th>Last date</th>
					<th>Registration URL</th>
					
				</tr>
				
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
			
				<tr>
					<td><?php echo "$id" ?></td>
					<td><?php echo "$Exam_name" ?></td>
					<td><?php echo "$Conductiong_Authority" ?></td>
					<td><?php echo "$minimum_Qualification" ?></td>
					<td><?php echo "$posts" ?></td>
					<td><?php echo "$Last_date" ?></td>
					<td><?php echo "$Reg_url" ?></td>
				</tr>
		<?php } ?>
			</table>
			
		</div>
		<div>
	</div>
</body>
</html>