<?php
isset($argc);
$p=0; 
if($argc!=1)
	{
		$p=$argv[1]; 
	}
$g=0;
$tru=0;
for ($i = 1; $i < $argc; $i++)
	{ 
		if(ord($argv[$i])<48||ord($argv[$i])>57)
		{
			$r=$i-1;
			echo "Error!! (you have entered charecter.. at ".$r." th position) \n";
			$tru=1;
		}
	}
if($tru==0)
{
	if($p<$argc-1)
	{
		for ($j = 2; $j < $argc; $j++)
		{ 
			for ($i = $j; $i < $argc; $i++) 
			{
				if($argv[$i]<$argv[$j])
				{
					$temp=$argv[$i];
					$argv[$i]=$argv[$j];
					$argv[$j]=$temp;

				}
			}
		}
	}
	else if($argc!=1 && $p>=$argc-1)
	{
		echo "Error!! (Number of elements you have passed are less than " .$p." ..) \n";
		$g=1;
	}
	if($argc==1)
		{
			echo "Error!! (you have entered nothing..) \n";
		}
	else if ($argv[1]!=NULL && $g==0)
		{
			echo $p . "th smallest number is '" . $argv[$p+1] . "'\n";
		}
}	
?>
