<<?php  
	require_once 'login.php';
	$conn = mysqli_connect($host_name,$user,$password,$database);

	$query2 = "SELECT * FROM {$table2}";
	$result2 = mysqli_query($conn,$query2);

	if(!$result2)
		die("Failed during query. <br/>".mysqli_error($conn));

	$rows1 = mysqli_num_rows($result2);

	echo "<h1>The details for {$table2} are : </h1><br/>";
	for($i=0;$i<$rows1;$i++){
		$cur_row = mysqli_fetch_row($result2);
		echo "Title : ".$cur_row[0]." <br/>";
		echo "Author : ".$cur_row[1]." <br/>";
		echo "Year : ".$cur_row[2]." <br/>";
		echo "<hr>";
	}require_once 'login.php';



?>