<?php



include "config.php";

		$name=$_POST["name"];
		$email=$_POST["email"];
		$phone=$_POST["phone"];
		$address=$_POST["address"];
		$city=$_POST["city"];
		$state=$_POST["state"];
		$training=$_POST["training"];
		$username=$_POST["username"];
		$password=$_POST["password"];
		$role="trainingcenter";
		$file='uplod/';
		$image=$_FILES["image"]["name"];
		$target_file=$file.basename($_FILES["image"]["name"]);
		move_uploaded_file($_FILES["image"]["tmp_name"],$target_file);

		$insert="insert into training_registration(name,email,phone,address,city,state,training,image,username,password,role) values('".$name."','".$email."','".$phone."','".$address."','".$city."','".$state."','".$training."','".$image."','".$username."','".$password."','".$role."')";
		$result=mysqli_query($connection,$insert);		
		
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{
		echo "<script>window.alert('Registerd successfully');window.location='index.php';</script>";
	}

	?>