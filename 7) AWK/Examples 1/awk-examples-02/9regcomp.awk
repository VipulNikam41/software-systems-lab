$1 ~ /R/  {print $0} 
$1 !~ /R/ {print "not R:", $0} 
