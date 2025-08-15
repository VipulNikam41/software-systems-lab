### needs userdata.txt as input 
 
function insert(sourcestring, POS, INS) {
           
  before_pos = substr(sourcestring, 1, POS) 
  after_pos = substr(sourcestring, POS + 1)
  return before_pos INS after_pos
}
 
 
### main routine 

{
print insert($1,4,"XX")
}

