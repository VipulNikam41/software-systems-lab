<<?php 
	require_once 'login.php';
	$conn = mysqli_connect($hostname,$user,$password,$database);

	if(!$conn)
		die('Connection Failed. <br/>'.mysqli_connect_error());

	$query1 = "SELECT * FROM {$table1}";
	$result1 = mysqli_query($conn,$query1);

	if(!$result1)
		die("Failed during query. <br/>".mysqli_error($conn));

	$rows1 = mysqli_num_rows($result1);
	echo "<h1>The details for {$table1} are : </h1><br/>";
	for($i=0;$i<$rows1;$i++)
	{
		$cur_row = mysqli_fetch_row($result1);
		echo "Author : ".$cur_row[0]." <br/>";
		echo "Publication : ".$cur_row[1]." <br/>";
		echo "<hr>";
	}
?>