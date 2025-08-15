# accessing required number of fields. 
 
//{
  total = i = 0
 
  do{
	++i ;
        printf i"\t"; 
	total += $i;
        printf("total is\t" total"\n");
  }while ( total <= 100)
 
#  }while ( total <= 100 && i <NF)
 
  print i, ":", total;
}
 
# what happens if total is less than 100 for all fields?

## need for data validation

