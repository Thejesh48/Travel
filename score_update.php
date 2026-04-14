<?php
	include "config.php";
	$stud_id=$_POST["stud_id"];
	$exam_name=$_POST["exam_name"];
	$stud_reg=$_POST["stud_reg"];
	$rank_e=$_POST["rank_e"];
	$month=$_POST["month"];
	$year=$_POST["year"];
	
	
	$string="insert into score_update(student_id,competative_exam_name, stud_reg_no, rank_earned, month,year,uploaded_date) VALUES('".$stud_id."','".$exam_name."','".$stud_reg."','".$rank_e."','".$month."','".$year."',now())";


		$result=mysqli_query($connection,$string);	
	
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{
		echo "<script>window.alert('Score Updated Successfully');window.location='update_score.php';</script>";
	}
	
	?>