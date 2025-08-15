BEGIN  {sum=0;
        print "Adds two more columns"
        print " "}
END {print NR
     print "average=", sum/NR}
 
//	{sum=sum+$2}
//      {print $1 "\t" $2 "\t" $1*3 "\t" $2*3}
