<?php
if (($_POST["uname"]=="vipul") && ($_POST["pword"]=="123"))
{
	header("location: album.php");
}
else
{
	print "Invalid details";
}
?>
