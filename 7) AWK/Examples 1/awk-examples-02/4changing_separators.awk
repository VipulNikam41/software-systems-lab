 
## pre-processing
 
BEGIN  {c=0 
	FS="@"
	RS="*"
	}
 
 
#### main input loop 
 
// 	{print "\n---------new record-------\n"
	 print
         print "\n"
	 print "$1 is:" $1
	 print "$2 is:" $2
	 print "$3 is:" $3
	 print "$4 is:" $4
	 print "$0 is:" $0
	 c++
	 print "NR (no. of records)" NR
	 print "NF (no. of fields):" NF
	}
 
 
#### post-processing

END 	{print "---------------------"
	 print "total records found:"c "\n"
	 print "FILENAME (name of ip file):" FILENAME"\n"
	 print "OFS (output field separator):" OFS"\n"
	 print "ORS (output record separator):" ORS"\n"
	 print "FS (input field separator):" FS"\n"
	 print "RS (input record separator):" RS"\n"
        }


