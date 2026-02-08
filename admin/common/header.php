<h1>
	ADMIN PANEL
</h1>
<hr>

<a href="dashboard.php">
	DASHBOARD 
</a>
|
<a href="category/list.php">
	CATEGORY
</a>
|
 
<?php
if(isset($_SESSION['user_id']))
{
?>
<a href="logout.php">
LOGOUT
</a>

<?php
}

else
{
	?>
<a href="index.php">
LOGIN
</a>

	<?php

}
?>


<hr>