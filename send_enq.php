<?php
	include "config.php";
	$upcoming_batch_id=$_POST["upcoming_batch_id"];
	$user_id=$_POST["user_id"];
	$inst_id=$_POST["inst_id"];
	
$insert="insert into enquiry_course(upcoming_batch_id,user_id,inst_id) values('".$upcoming_batch_id."','".$user_id."','".$inst_id."')";
		$result=mysqli_query($connection,$insert);		
		if(!$result)
		{
			die(mysqli_error($connection));
		}
		else{
			echo "<script>window.alert('Your Request Sent to Training Center, We will Contact you soon'); window.location='userhome.php';</script>";
		}
	?>