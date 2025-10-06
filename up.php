<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>user portal</title>
</head>
<style type="text/css">
	.bg{
			background-image: url('img/1.png');
			background-size: 1540px;
</style>
<body class="bg">
	<h1 style="color:blue;font-style: italic;font-size:50px;text-align: center;">USER PORTAL</h1>
<?php
echo "WELCOME".$_SESSION["email"];
?>
<span style="color:yellow;margin-left:400px;font-family:sans-serif;font-size:30px;"><a href="delete.html"style="text-decoration: none;color: grey;"> DELETE ACCOUNT</a></span>
   <span style=";margin-left:70px;font-family:sans-serif;font-size:30px;color: yellow;"><a href="show.html"style="text-decoration: none;color: grey;">SHOW DETAILS</a></span>
   <span style="color:yellow;margin-left:60px;font-family:sans-serif;font-size:30px; "><a href="edit.html"style="text-decoration: none;color: grey;"> EDIT PROFILE</a></span>
  
</body>
</html>