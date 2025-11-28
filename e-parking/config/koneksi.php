<?php
	$user = "root";
	$pass ="";
	$db = "parking";
	$host = "localhost";
	
	$conn = mysqli_connect($host, $user, $pass, $db) or die("Connection error" . mysqli_connect_error());
	
 ?>