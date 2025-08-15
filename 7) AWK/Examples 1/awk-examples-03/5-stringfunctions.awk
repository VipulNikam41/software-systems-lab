### needs names.txt as input
# initialize strings  
BEGIN {  
	upper="ABCDEFGHIJKLMNOPQRSTUVWXYZ" 
	lower="abcdefghijklmnopqrstuvwxyz"
}
# for each input line
{
        # print the record with length of first field
	printf("%s \t %d \n",$0, length($0))
	# get first character of first word
		FIRSTCHAR = substr($1, 1, 1)
 
	# get position of FIRSTCHAR in lowercase array; if 0, ignore
		if (CHAR = index(lower, FIRSTCHAR))
 
	# change $1, using position to retrieve
	# uppercase character and assign it to first field 
    $1 = substr(upper, CHAR, 1) substr($1, 2)
 
	# print record and its length
		printf("%s \t %d \n",$0, length($0))
}

### substr, index, length
