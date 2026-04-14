<?php
	include "config.php";

	$name=$_POST["name"];
	$c_name=$_POST["c_name"];
	$c_date=$_POST["c_date"];
	$title=$_POST["title"];
	
	$file='uplod/';
		$image=$_FILES["image"]["name"];
		$target_file=$file.basename($_FILES["image"]["name"]);
		move_uploaded_file($_FILES["image"]["tmp_name"],$target_file);
		
	
	
	$string="insert into upload_details(name, competative_exam_name, competative_exam_on, title, document_upload, uploaded_date) 
	VALUES('".$name."','".$c_name."','".$c_date."','".$title."','".$image."',now())";

	$result=mysqli_query($connection, $string);
	
	if(!$result)
	{

		die(mysqli_error($connection));
	}
	else
		{
			echo"<script>window.alert('Study Material Uploaded Successfully');window.location='upload_studymaterials.php'; </script>";
		}

	
	?>