#include<iostream>
int main () {
   char command[50] = "ls -l";
   system(command);
   return 0;
}
// #include <iostream>
// #include <dirent.h>
// #include <sys/types.h>

// using namespace std;
// void list_dir(const char* /180010041/q1) {
//    struct dirent *entry;
//    DIR *dir = opendir(/180010041/q1);
   
//    if (dir == NULL) {
//       re\turn;
//    }
//    while ((entry = readdir(dir)) != NULL) {
//    cout << entry->d_name << endl;
//    }
//    closedir(dir);
// }
// int main() {
//    list_dir("/home/username/Documents");
// }