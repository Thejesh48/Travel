<?php
	include 'config.php';

	$pull=$_GET['push'];
	$delete="delete from training_registration where id='$pull'";
	$result=mysqli_query($connection,$delete);
	if(!$result)
	{
		die(mysqli_error($connection));	
	}
else
{
	echo "Data Rejected Succesfully ";
}

?> 