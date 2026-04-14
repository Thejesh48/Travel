<?php



include "config.php";

		$name=$_POST["name"];
		$email=$_POST["email"];
		$phone=$_POST["phone"];
		$address=$_POST["address"];
		$city=$_POST["city"];
		$state=$_POST["state"];
		$qualification=$_POST["qualification"];
		$username=$_POST["username"];
		$password=$_POST["password"];
		$role="user";

		$insert="insert into registration_details(name,email,phone,address,city,state,qualification,username,password,role) values('".$name."','".$email."','".$phone."','".$address."','".$city."','".$state."','".$qualification."','".$username."','".$password."','".$role."')";
		$result=mysqli_query($connection,$insert);		
		$insert1="insert into login(username,password,role) values('".$username."','".$password."','".$role."')";
		$result1=mysqli_query($connection,$insert1);
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{
		echo "<script>window.alert('Registerd successfully'); window.location='index.php';</script>";
	}

	?>