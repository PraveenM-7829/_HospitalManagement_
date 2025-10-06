<?php
$host="localhost:3306";
$user='root';
$pass="";
$db='hospital';

$con=mysqli_connect($host,$user,$pass,$db);
if($con)
{
  echo" <h1> AAYU HOSPITAl</h1>";
 
$sql="select name,email,addr,city,cont,addar,dob,disease,pwd,pwd1 from aayu ";
 if(mysqli_query($con,$sql))
    {
	    $result = $con->query($sql);
		if ($result->num_rows > 0) 
		{
           while($row = $result->fetch_assoc())
		    {
        echo "
		<table style='border: 2px solid black;width:1000px;text-align:center'>
		<th> NAME</th>
		<th> EMAIL</th>
		<th> ADDRESS</th>
		<th> CITY</th>
		<th> CONTACT</th>
		<th>ADDAR CARD NUMBER</th>
		<th>DATE OF BIRTH</th>
		<th>DISEASE</th>
		<th>pwd</th>
		<th>pwd1</th>
		<tr>
		 <td>". $row["name"]. "</td>
		 <td>" . $row["email"] . "</td>
		  <td>" . $row["addr"] . "</td>
		 <td>" . $row["city"] . "</td>
		 <td>" . $row["cont"] . "</td>
		 <td>" . $row["addar"] . "</td>
		  <td>" . $row["dob"] . "</td>
		   <td>" . $row["disease"] . "</td>
		 <td>" . $row["pwd"] . "</td>
		  <td>" . $row["pwd1"] . "</td>
		
		</tr>
		</table>
		
		
		
		";
        }
		 }
		 }
 
 else
  {
     echo"<script> alert('Somthing Went Wrong')</script>";
  }  
  }
?>
 