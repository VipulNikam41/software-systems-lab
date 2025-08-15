BEGIN {
man = "user"
print "Enter User : " ,man
}
$1==man && NR == 3 {print "User ", man, " last logged in on ", $4 , $5 ,$6}
$1==man && NR == 3 {print ("Session lasted from ") $7 " to " $9 }
#$1=="reboot" && $10!="running" && NR == 4 {print ("Session lasted from ") $8 " to " $10 }

