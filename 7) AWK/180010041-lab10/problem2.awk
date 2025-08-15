BEGIN {num = 0;print "Number Of Devices On Full Capacity:"}

substr($5,1,length($5)-1) == 100 {count++ ; print $1}

END { print "Total:  " count " devices"}