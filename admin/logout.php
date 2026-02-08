<?php include("common/top.php"); ?>
<!DOCTYPE html>
<html>
<head>
	<?php include("common/head.php"); ?>
</head>
<body>
<?php 
session_destroy();  
unset($_SESSION['user_id']);
unset($_SESSION['username']);
header("location: index.php");
?>

</body>
</html>