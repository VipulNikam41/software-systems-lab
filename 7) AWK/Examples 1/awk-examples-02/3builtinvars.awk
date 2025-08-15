BEGIN  {c=0 }
END 	{print "---------------------"
	 print "total records found:" c
	 print "FILENAME (name of ip file):"FILENAME""
	 print "OFS (output field separator):"OFS"xyz"
	 print "ORS (output record separator):" ORS"xyz"
	 print "FS (input field separator):" FS"xyz"
	 print "RS (input record separator):" RS"xyz"
        }

/R/ 	{print "---------new record-------"
	 print
	 print "$1 is:" $1
	 print "$2 is:" $2
	 print "$3 is:" $3
	 print "$4 is:" $4
	 print "$0 is:" $0
	 c++
	 print "NR (no. of records)" NR
	 print "NF (no. of fields):" NF
	}
