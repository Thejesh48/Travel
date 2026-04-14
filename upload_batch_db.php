<?php
	include 'config.php';
	$institute_id=$_POST['institute_id'];
	$Conducting_Authority=$_POST['Conducting_Authority'];
	$course_name=$_POST['course_name'];
	
	$description=$_POST['description'];
	$starts=$_POST['starts'];
	
		$insert="insert into upcoming_batches(inst_id,compe_exam,course_name,description,date)values('".$institute_id."','".$Conducting_Authority."','".$course_name."','".$description."','".$starts."')";
		$result=mysqli_query($connection,$insert);
	
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{
		echo "<script>window.alert('Batch Uploaded successfully');window.location='trainingcenterhome.php';</script>";
	}

	?>
