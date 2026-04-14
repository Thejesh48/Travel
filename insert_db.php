<?php
	include 'config.php';
	$examname=$_POST['examname'];
	$Conducting_Authority=$_POST['Conducting_Authority'];
	$Education_Qualificaion=$_POST['Education_Qualificaion'];
	$posts=$_POST['posts'];
	$Last_date=$_POST['Last_date'];
	$link=$_POST['link'];
	
	
	$query = "INSERT INTO exam(Exam_name, Conductiong_Authority, minimum_Qualification, posts, Last_date, Reg_url) 
	VALUES ('".$examname."','".$Conducting_Authority."','".$Education_Qualificaion."','".$posts."','".$Last_date."',
	'".$link."')";
	
	$res1 = mysqli_query($connection, $query);
	
	if($res1)
	{
		echo "<script>window.alert('Uploaded successfully');window.location='exam_details.php';</script>";
		
	}
	else
	{
		die(mysqli_error($connection));
		
	}
	
?>