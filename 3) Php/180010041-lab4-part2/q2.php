<?php

isset($argc);
for ($t = 0; $t < $argc; $t++)
	{
		$argv1[$t]=strtolower($argv[$t]);
		$temp[$t]=0;
	}
sort($argv1);
if ($argc!=1)
{
	#$temp[20]={0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0};
for ($j = 0; $j < $argc; $j++)
	{ 
		for ($i = $j; $i < $argc; $i++) 
		{
			$c=strcmp($argv1[$i],$argv1[$j]);
			if($c==0)
			{
				$temp[$j]+=1;
			}
		}
	} 
$f=1;
for ($t = 0; $t < $argc; $t++)
	{ 
		$g=strcmp(strtolower($argv[0]),$argv1[$t]);
		if($t!=0)
		{ $f=strcmp($argv1[$t-1],$argv1[$t]); }
		if($g!=0 && $f!=0)
		{
			echo $argv1[$t] . "\toccurred\t" . $temp[$t] . " \ttimes\n";
		}
	}
}
?>