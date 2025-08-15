### needs conferences.txt 
 
#0
BEGIN { FS = "\t"; OFS = "\t"
	# prompt user
	printf("Enter a conference name: ")
}
 
#1 read local file named conferences.txt
FILENAME == "conferences.txt" {
# load each conferences entry into an array 
        split($0,try,"\t")
	entry[try[$1]] = try[$2]
	next
}
 
 
#2 scan for command to exit program
$0 ~ /^(quit|[qQ]|exit|[Xx])$/ { exit }
 
 
 
#3 process any non-empty line
$0 != "" {
	if ( $0 in entry ) {
		# it is there, print definition
		print entry[$0]
	} else
		print $0 " conference not found"
}


#4 prompt user again for another term
{
	printf("Enter another conference name (q to quit): ")
}

 
#### array, checking array membership,  setting an input loop.
 

