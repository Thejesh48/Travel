<?php
		/*echo $_POST["fname"];
		echo "<br/>";
		echo $_POST["lname"];
		echo "<br/>";
		echo $_POST["Phone"];
		echo "<br/>";
		echo $_POST["email"];
		echo "<br/>";
		echo $_POST["address"];
		echo "<br/>";
		echo $_POST["city"];
		echo "<br/>";
		echo $_POST["state"];*/
		

		include "config.php";
		$id=$_POST["id"];
		$name=$_POST["name"];
		$phone=$_POST["phone"];
		$email=$_POST["email"];
		$address=$_POST["address"];
		$city=$_POST["city"];
		$state=$_POST["state"];
		$qualification=$_POST["qualification"];
		/*$username=$_POST["username"];
		$password=$_POST["password"];*/
		$role="user";


		// UPDATE `problemdetails` SET `lastname`='rao' where id=7;
		
		$insert="update registration_details set name='".$name."',phone='".$phone."',email='".$email."',address='".$address."',city='".$city."',state='".$state."',qualification='".$qualification."' where id='".$id."'";




		/*(FirstName,LastName,Phone,Email,Address,City,State,username,password) values('".$FirstName."','".$LastName."','".$Phone."','".$Email."','".$Address."','".$City."','".$State."','".$username."','".$password."')";*/
		$result=mysqli_query($connection,$insert);		
		
		if(!$result)
	{
		die(mysqli_error($connection));

	}
	else{
		echo "<script>window.alert('Profile Update successfully');window.location='userprofile.php';</script>";
	}

	?>
