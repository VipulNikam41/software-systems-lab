{
	printf $0 > "newFile.txt";
  	for (j=1; j<=NF;j++)
	{
          	gsub(/"[*^(),\.!_?~;':]/,"")
           	printf " " length($j) > "newFile.txt"
        }
     	printf "\n" > "newFile.txt"
}
