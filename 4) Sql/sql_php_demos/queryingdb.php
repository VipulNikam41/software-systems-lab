<?php
 
    require_once 'login.php';
 
    $conn = mysqli_connect($db_hostname, $db_user, $db_password, $db_database);
 
    if (!$conn) {
        die('<p>Connection failed: <p>' . mysqli_connect_error());
    }
    echo '<p>Connected successfully</p>';
 
 
    $query="select * from classics";
    $result=mysqli_query($conn,$query); 
 
    if (!$result) {
        die('<p>query failed: <p>' . mysqli_error());
    }
    echo '<p>queried successfully</p>';
 
   $numrows=mysqli_num_rows($result);
   
   printf("number of rows in table authors is %d", $numrows);
   echo "<br>";
 
 

   for($j=0;$j<$numrows;++$j){
       $rows=mysqli_fetch_row($result); 
        echo "id:". $rows[0]."<br>";
        echo "name:". $rows[1]."<br>";
        echo "email:". $rows[2]."<br>";
   } 
 
 
mysqli_close($conn); 
 
?>

