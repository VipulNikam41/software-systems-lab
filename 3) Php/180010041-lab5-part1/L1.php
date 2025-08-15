<?php
    $target_dir="uploads/";
    $target_file =$target_dir. basename($_FILES["filetoupload"]["name"]);
    $file= basename($target_file);
    $uploadok =1;
    $FileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
   
   function customError($errno, $errstr) 
   {
 		echo "Error: [$errno] <br>$errstr \n";
  		die();
  	}
  
  	set_error_handler("customError",E_USER_ERROR);
    
    if($_FILES["filetoupload"]["size"]>2000)
    {
		echo "your file is big in size than required.<br>";
    	$uploadok = 0;		
	}
   if($FileType!="txt")
   {	
		trigger_error("input file should have extension.txt.<br>go to html page again.",E_USER_ERROR);
       	$uploadok = 0;
   }
	if($uploadok == 1)
	{
	   if (move_uploaded_file($_FILES["filetoupload"]["tmp_name"], $target_file)) 
	    {	
	    	$uploadok = 1;
	    }
	   else 
	    {
	        echo "Sorry, there was an error uploading your file.";
	        $uploadok = 0;
	    }
	}

if($uploadok ==1)
{
   	echo "The file ". basename( $_FILES["filetoupload"]["name"]). " has been uploaded.<br>";
         
    $file = $_FILES["filetoupload"]["name"];
    echo $file."<br>";
   
    $a=array();
	$m=array();
	$arr=array();
	$str="";
	$i=0;
	$myfile = fopen($target_file, "r");
	$ch=fgetc($myfile);

	while(!feof($myfile))
	{
		if($ch!=' ')
		{
			$str=$str.$ch;
		}
		else
		{
			$a[$i]=$str;
			$i=$i+1;
			$str="";
		}
		$ch=fgetc($myfile);
	}

	$a[$i]=$str;

	for($x = 1; $x < count($a); $x++) 
	{
		$a[$x]=strtolower($a[$x]);
	}

	$l=count($a);
	$m=$a;

	for($i=0;$i<count($a);$i++)
	{
		$j=$i;
		$temp=$a[$i];
		for($k=0;$k<count($a);$k++)
		{
			if($uploadok ==1)
			{
				if($j!=$k)
				{
					if($temp==$a[$k])
					{
						$a[$k]="";
						$l=$l-1;
					}
				}
			}
		}
	}
			
	$a[count($a)-1]="";
	$i=0;

	for($x=0;$x<count($a);$x++)
	{
		if($a[$x]!="")
		{
			$arr[$i]=$a[$x];
			$i=$i+1;
		}
	}
	
	sort($arr);
	$c=0;
	echo "<table border=1>
		<th>
		<td>Word</td>
		<td>Frequency</td>
		</th>
		</table>";
	for($x=0;$x<count($arr);$x++) 
	{
		for($y=0;$y<count($m);$y++)
		{
			if($arr[$x]==$m[$y])
			{
			    $c=$c+1;
			}
		}
				     
		echo " <table border=1>
				  <tr>
				    <td>".$arr[$x]."</td>
				    <td>".$c."</td>
				  </tr>
				</table>" ;
		$c=0;
	}
	fclose($myfile);
}