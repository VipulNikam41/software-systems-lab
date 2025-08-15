<?php
    require_once 'login.php';
 

    $conn = mysqli_connect($db_hostname, $db_user, $db_password);
 
    if (!$conn) {
        die('<p>Connection failed: <p>' . mysqli_connect_error());
    }
    echo '<p>Connected successfully</p>';
   
   mysqli_close($conn); 
 
?>

