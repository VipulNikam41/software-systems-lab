filo="output.txt"
if [ $# -eq 1 ]
then
           file=$1
           lines=`grep -c ".*" $file`
           i=1
           line=`head -$i $file | tail -1`
           echo "1) $line" > $filo
           i=2
           while [ $i -le $lines ]
           do
                      line=`head -$i $file | tail -1`
                      i=`expr $i + 1`
                      p=`expr $i - 1`
                	  	echo "$p) $line" >> $filo
		   done
else
           echo "Pass one command line argument i.e file_name"
fi
