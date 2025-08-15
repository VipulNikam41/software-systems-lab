# reverse - print input in reverse order line by line
{line[NR]=$0}
END { for (i=NR; i>0; i=i-1)
	  print line[i]
    }
