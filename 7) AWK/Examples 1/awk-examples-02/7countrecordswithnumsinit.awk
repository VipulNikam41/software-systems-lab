BEGIN  {c=0;}
END    {print c}
/([0-9]+)|([a-z]+)/	{c++}

## modify it to count only number lines 
## and only letter lines
## and both
