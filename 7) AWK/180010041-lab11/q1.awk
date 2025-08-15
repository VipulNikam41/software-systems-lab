{ 
	for (i=1; i<=NF; i++)
	{
		RtoC[NR,i]= $i
	}
} 
NF>p{p=NF}  
END{
	for (j=1; j<=p; j++)
	{
		str=RtoC[1,j]
		for (i=2; i<=NR; i++)
		{
			str = str " " RtoC[i,j];
		}
	print str
	} 
}
