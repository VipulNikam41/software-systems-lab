<?php
isset($argc);
$tru=0;
for ($i = 1; $i < $argc; $i++)
	{
		$target_file[$i] =$target_dir. basename($_FILES["filetoupload"]["name"]);
		$FileType[$i] = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
	}
for ($i = 1; $i < $argc; $i++)
	{ 
		if($FileType[$i]!="txt")
		{
			echo "Error!! (you have entered Non Text File..) \n";
			$tru=1;
		}
	}
?>
