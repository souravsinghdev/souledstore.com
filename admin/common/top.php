<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "souledstore";

$project_url = "http://localhost/souledstore.com/";

// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

if ($con->connect_error) {
  die("Connection failed: " . $con->connect_error);
}


session_start();


function is_login()
{
	if(isset($_SESSION['user_id']))
		return(true);
	else
		return(false);
}
?>
