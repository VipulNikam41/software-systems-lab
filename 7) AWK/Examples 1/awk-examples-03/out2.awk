{print $1 > "unsorted.txt"
# command = "sort -r > sorted.txt"
# print $1 |command}

## following line combines these two lines.
print $1 | "sort -r > sorted.txt"
}

