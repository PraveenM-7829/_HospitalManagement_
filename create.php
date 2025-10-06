<?php
$host="localhost:3306";
$user='root';
$pass="";
$db='hospital';
$con=mysqli_connect($host,$user,$pass,$db);
if($con)
{
  echo" <h1> AAYU HOSPITAL</h1>";
$sql="insert into aayu values('".$_POST['name']."','".$_POST['email']."','".$_POST['addr']."','".$_POST['city']."', '".$_POST['cont']."', '".$_POST['addar']."', '".$_POST['dob']."', '".$_POST['disease']."', '".$_POST['pwd']."','".$_POST['pwd1']."')";
  if($_POST['pwd']==$_POST['pwd1'])
  
    if(mysqli_query($con,$sql))
    {
	  echo"<script> alert('Registration Done Successfully .... Thank You')</script>";
	  //header("Location: .html");
	}
   
  
  
  
  else
  {
   echo"<script> alert('Somthing Went Wrong')</script>";
  // header("Location: .html");
  }  
}

?>
 