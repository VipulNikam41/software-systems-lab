<?php
	require_once 'login.php';
	$conn = mysqli_connect($host_name,$user,$password,$database);

	if(!$conn)
		die('Connection Failed. <br/>'.mysqli_connect_error());

	$query1 = "SELECT * FROM {$table1}";
	$result1 = mysqli_query($conn,$query1);

	$query2 = "SELECT * FROM {$table2}";
	$result2 = mysqli_query($conn,$query2);

echo "<h1>{$table1} are here : </h1><br/>";
	if(!$result1)
		die("Failed during query. <br/>".mysqli_error($conn));
	else
	{
		$rows1 = mysqli_num_rows($result1);
		echo "<h5>There are already {$rows1} authors !! : </h5><br/>";
	}

	echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="showauthor.php">
		<button type="submit">Show</button>

	</form>
	<hr>
	<br/><br/>	
_END;

echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="addauthor.php">
		Author : 
		<input type="text" name="author">
		<br>
		Publisher : 	
		<input type="text" name="publisher">
		<br>
		<button type="submit">Add a record</button>
	</form>
	<hr>
	<br/><br/>	
_END;

echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="deleteauthor.php">
		Author : 
		<input type="text" name="author">
		<br>
		Publisher : 	
		<input type="text" name="publisher">
		<br>
		<button type="submit">Delete a record</button>

	</form>
	<hr>
	<br/>
_END;

	echo "<h1>{$table2} are here : </h1><br/>";
	if(!$result2)
		die("Failed during query. <br/>".mysqli_error($conn));
	else
	{
		$rows2 = mysqli_num_rows($result2);
		echo "<h5>There are already {$rows2} authors !! : </h5><br/>";
	}
	echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="showtitle.php">
		<button type="submit">Show</button>

	</form>
	<hr>
	<br/><br/>	
_END;

echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="addtitles.php">
		Title : 
		<input type="text" name="title">
		<br>
		Author : 
		<input type="text" name="author">
		<br>
		year : 
		<input type="number" name="year" min="1000" max="9999">
		<br>
		<button type="submit">Add a record</button>

	</form>

	<br/><br/>	
_END;

echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="deletetitles.php">
		Title : 
		<input type="text" name="title">
		<br>
		Author : 
		<input type="text" name="author">
		<br>
		year : 
		<input type="number" name="year" min="1000" max="9999">
		<br>
		<button type="submit">Delete a record</button>

	</form>
	<hr>
	<br/><br/>	
_END;
echo <<< _END
	<form enctype="multipart/form-data" method="POST" action="updateyear.php">
		Title : 
		<input type="text" name="title">
	<!--
	<br>
		Author : 
		<input type="text" name="author">
	-->
	<br>
		year : 
		<input type="number" name="year" min="1000" max="9999">
		<br>
		<button type="submit">Update year.</button>

	</form>
	<hr>
	<br/><br/>	
_END;

echo <<< _END
	<h1>SEARCH:</h1>
	<br>
	Find Details Corresponding To The Publisher :
	<form enctype="multipart/form-data" method="POST" action="querypublisher.php">
		Publisher : 
		<input type="text" name="title">
	<!--
	<br>
		Author : 
		<input type="text" name="author">
		<br>
		year : 
		<input type="number" name="year" min="1000" max="9999">
	-->
	<br>
		<button type="submit">Search Publisher.</button>

	</form>
	<br/><br/><br/><br/><br/>
_END;

echo <<< _END
	Find Details Corresponding To The Book :
	<form enctype="multipart/form-data" method="POST" action="querytitle.php">
		Title : 
		<input type="text" name="title">
	<!--
	<br>
		Author : 
		<input type="text" name="author">
		<br>
		year : 
		<input type="number" name="year" min="1000" max="9999">
	-->
	<br>
		<button type="submit">Search Title.</button>

	</form>
	<hr>
	<br/><br/><br/><br/><br/>
_END;



?>