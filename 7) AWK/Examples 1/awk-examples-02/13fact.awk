BEGIN {
 printf ("Enter a number : ");
}

$1 ~ /^[0-9]+$/ {

	number = $1 ;
        if (number == 0) 
           fact=1
	else 
	   fact=number 

       for ( x= number -1; x >1; x--)
	   fact *= x

       printf("Fact of number %d is \t : %d\n",number,fact)
       exit
}

{printf("Invalid entry: Enter a valid number:")
} 
 
 
END {
printf("End of factorial computing awk program\n");
} 
 

