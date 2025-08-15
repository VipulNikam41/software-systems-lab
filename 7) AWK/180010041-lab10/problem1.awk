BEGIN {print "File System|Available Storage|Used|Percentage"}

substr($5,1,length($5)-1)+0 > 30 {print $1 "|" $2 "|" $3 "|" $5}