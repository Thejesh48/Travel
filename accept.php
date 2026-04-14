<?php
  include 'config.php';
    $pull=$_GET['push'];
    $update="update training_registration set status='Accepted' where id='$pull'";
     $result=mysqli_query($connection,$update);
     $role="trainingcenter";
    $select="select * from training_registration where id='$pull'"; 
    $result1=mysqli_query($connection,$select);
      while($fetch=mysqli_fetch_assoc($result1))
                      {
                        
                      
                        $username=$fetch['username'];  
                        $password=$fetch['password'];
                       $status=$fetch['status'];  
                     
                       } 
    

$insert="insert into login(username,password,role) values('".$username."','".$password."','".$role."')";
$result3=mysqli_query($connection,$insert);
  if(!$result3)
  {
    die(mysqli_error($connection));
  }
  else{
    echo "<script>window.alert('Training Center Application Approved Sucessfully');window.location='latest_course_march5.php'</script>";
  }
   
    if(!$result3)
    {
      die(mysqli_error($connection));
    }
    else
    {
          echo "<script>window.alert('Training Center application successfully verified');window.location='userhome.php';</script>";
    }

?>