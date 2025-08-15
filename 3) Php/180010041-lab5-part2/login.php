<?php
if (($_POST["uname"]=="eval") && ($_POST["pword"]=="eva"))
{
	header("location: album.php");
}
else
{
	print "Invalid details";
}
?>