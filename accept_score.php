<?php
include "config.php";
include "sesssion.php";

	$pull=$_GET['op'];

	$update="update score_update set status='accepted' where id='$pull'";
	$result=mysqli_query($connection,$update);

  if(!$result)
  {
    die(mysqli_error($connection));
  }
  else{
    echo "<script>window.alert('Exam Score Verified Successfully');window.location='subadminhome.php'</script>";
  }
 
?>