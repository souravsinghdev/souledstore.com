<?php
// session_start();
include "common/top.php";

$message="";

if (isset($_SESSION['username']) && isset($_SESSION['user_id'])) {
   header("location: dashboard.php");
}


function validate($username,$password)
{
    global $con;
    $flag=false;

   $sql="SELECT * from user where username='$username' and password='$password'";

   $result = $con->query($sql);

    if ($result->num_rows>0) 
    {
        if (isset($_POST['check'])) {   // FIXED
            setcookie('username', $username, time() + (86400 * 30), "/");
            setcookie('password', $password, time() + (86400 * 30), "/");
        }   

        $row = $result->fetch_assoc();
        $_SESSION['user_id']=$row['user_id'];
        // $_SESSION['username']=$row['username'];

        $flag=true;
    }
    return $flag;
}


   // check if cookie is already created
   if (isset($_COOKIE['username'])) 
   {
      $username=$_COOKIE['username'];
      $password=$_COOKIE['password'];
     
      header("location: dashboard.php"); 	  	
      
   }


if(isset($_POST['username']) && isset($_POST['password']))
  {
     extract($_POST);

     if(validate($username,$password)==true)
    {
      header("location: dashboard.php");  
    }
    else
    {
       $message='Login Failed !!....';
    }
  }

?>

<!DOCTYPE html>
<html>
<head>
	<?php include "common/head.php" ?>
</head>
<body>
   <?php include "common/header.php" ?>

   <?=$message; ?>

   <form method="post" action="index.php">
   	 username:<input type="text" name="username"><br><br>
   	 password<input type="password" name="password"><br><br>
   	 <label>
   	 	 <input type="checkbox" name="check">
   	 </label><br>
   	 <input type="submit" name="done" value="submit">
   </form>
</body>
</html>