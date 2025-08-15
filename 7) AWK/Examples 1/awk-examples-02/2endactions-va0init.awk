## count blank lines
BEGIN {x=0
}
 
/^$/ { ++x
}

END { print x
}

