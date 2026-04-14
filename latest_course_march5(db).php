<?php
	include "config.php";
	
			$name=$_POST['name'];
			$email=$_POST['email'];
			$phone=$_POST['phone'];
			$address=$_POST['address'];
			$city=$_POST['city'];
			$state=$_POST['state'];
			$training=$_POST['training'];
			$username=$_POST['username'];
			$password=$_POST['password'];
			
			

			$file='upload/';
			$image=$_FILES["image"]["name"];
			$targetfile=$file.basename($_FILES["image"]["name"]);
			move_uploaded_file($_FILES["image"]["tmp_name"],$targetfile);

	
			
			


	$insert="insert into training_registration(name,email,phone,address,city,state,training,username,password,image)values('".$name."','".$email."','".$phone."','".$address."','".$city."','".$state."','".$training."','".$username."','".$password."','".$image."')";


	$res=mysqli_query($connection,$insert);
if(!$res)
	{
		die(mysqli_error($connection));
	}
	else{
		echo "<script>window.alert('image viewed');
		</script>";
	}
?>