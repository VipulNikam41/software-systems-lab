if [ $# -eq 1 ]
then
           file=$1
           lines=`grep -c ".*" $file`
           #lines=`expr $lines - 1`
           echo "$lines lines in \"$file\""
else
           echo "Pass one command line argument i.e file_name"
fi
