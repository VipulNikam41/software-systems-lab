### needs input diagonal.txt 
 
 
BEGIN{ FS=","
       for (i=1;i<=3;++i) {
      	 for (j=1;j<=3;++j) {
       		matrix[i,j]=0
         } 
       }
}

{ matrix[$1,$2]=1 }

END { for (i = 1; i <= 3; ++i){
		for (j = 1; j <= 3; ++j)
   			printf("%d\t", matrix[i,j])
   		printf("\n")
    }
}


