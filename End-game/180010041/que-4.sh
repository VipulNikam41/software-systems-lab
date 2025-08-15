# car rac cra
# sky yks syk
# small smlla sallm
# large lareg lager
# bank bakn bnka
# book obok oobk
# pen nep enp
# nitro ortin nitor
# lake kale alek

if [ $# -eq 1 ]
then
           file=$1
           lines=`grep -c ".*" $file`
           if ["car" == lines]
           	then
           	echo "hi"
           #lines=`expr $lines - 1`
           # echo "$lines lines in \"$file\""
fi