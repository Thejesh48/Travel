<?php



include "config.php";

		$name=$_POST["name"];
		$email=$_POST["email"];
		$phone=$_POST["phone"];
		$username=$_POST["username"];
		$password=$_POST["password"];
		$role="subadmin";

		
		$insert="insert into  subadmin_registration(name,email,phone,username,password,role) values('".$name."','".$email."','".$phone."','".$username."','".$password."','".$role."')";
		$result=mysqli_query($connection,$insert);		
		$insert1="insert into login(username,password,role) values('".$username."','".$password."','".$role."')";
		$result1=mysqli_query($connection,$insert1);
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{

		echo "<script>window.alert('Subadmin Created successfully');window.location='create_sub_admin.php';</script>";
	}

	?>