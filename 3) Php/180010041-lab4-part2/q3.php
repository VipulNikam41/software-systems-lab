<?php
isset($argc);

$m=0;

if ($argc<3)
{
	echo "Error!! (You Have Entered Less Inputs..)\n";
}
else if ($argc>3)
{
	echo "Error!! (You Have Entered More Inputs..)\n";
}
else if ($argc==3)
{
	$x= $argv[1] ;
	$y= $argv[2] ;
	$xl=strlen($x);
	$yl=strlen($y);
	
	for ($j = 0; $j < $xl; $j++)
		{
			if($x[$j]==$y[0])
		{
		$s=0;
		$i=$j+1;
			for ($k = 1; $k < $yl; $k++)
				{
					if($x[$i]==$y[$k])
						{
							$s++;
						}
				$i++;
				}
					if($s==$yl-1)
						{
							$h[$m]=$j;
							$m++;
						}
		}
		}			
	echo $m."\n";
	for ($b = 0; $b < $m; $b++)
		{
			echo $h[$b] . "\n";
		}
}
?>