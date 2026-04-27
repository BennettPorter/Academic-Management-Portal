# Phase 3 Demo

This is how to set up and run the Android app.

## Start services using XAMPP

### IF YOU HAVE DONE THESE STEPS BEFORE, JUST MAKE SURE YOU HAVE DONE THEM CORRECTLY IN ORDER FOR THE ANDROID APP TO WORK. KEEP ALL PHASE 2 AND PHASE 3 FILES AND DIRECTORIES

Clone the repo: ````https://github.com/omartheone104/Team-7-Database-II-Project.git````

On Windows, install XAMPP, then open it ans start 'Apache' and 'MySQL'.

On macOS, open XAMPP (in Finder, go to Applications, then XAMPP, and open "manager-osx.app"). Select the "Manage Servers" tab and click the "Start All" button.

Note that the Apache service listens on 80, and the MySQL service listens on 3306. If these ports are already in use, the service will not be able to start. You need to kill the processes that occupy these ports and start the services again.

## Initialize Demo Database

Open ````http://localhost/phpmyadmin```` and you should see the phpMyAdmin panel. Click "new" in the sidebar and create a database named "db2". Then, you should see an entry named "db2" in the sidebar. Click the "db2" entry and select the "SQL" tab.

Copy content in ````sql/DB2-all.sql```` and paste it in the textfield in the "SQL" tab. Next, press the "Go" button at the bottom. You might have to do multiple pastes due to the size of the content. Make sure your copy of "db2" is the same in MySQL.

## Move Phase 3 to htdocs

The ````htdocs```` directory is the document root. It is where the web server looks for files to serve over HTTP. Find the XAMPP "htdocs" directory in your file system. On Windows, it can be ````C:\xampp\htdocs\```` (if you install it elsewhere, you need to find it by yourself). On macOS, it should be ````/Applications/XAMPP/xamppfiles/htdocs````.

Paste the ````phase3```` directory in the ````htdocs```` directory.

## Run Phase 3 Demo

Open the ````phase3```` directory using Android Studio. Android Studio detects that the build.gradle file is present in the root directory, so it will treat it as an Android application project. It will then do the following:

+ Install dependencies (~3 minutes)
+ Syncing the project (this will change the display of the directory structure) (1 minute)
+ Indexing (~1 minute)

If nothing goes wrong, click the green triangle button in the top-right corner. Android Studio will start building the project (that is, compile Java files into bytecode files). This will take around 3 minutes for the first time.

After building, Android Studio will start the default emulator (or "virtual device"), and the application will be automatically opened.

You will see a login page. For all types of accounts to login, look at ````dbii_user_data.txt````. If you want to retrieve login information, then provide an email that corresponds to the account you are trying to retrieve. If you want to reset your password, please, provide the accounts ID, email and new password to change it.

We created a step-by-step guide for going through each feature of this android app database. Lets start!

If there are any problems when going through the steps. Create an issue and we will look into it. Thank you.

### Welcome Page

1. Open the app in Android Studio and run it
2. Lets say you forgot your ID, enter ````admin@uml.edu```` in Forget Info
3. Change admin password: A0123456, ````admin@uml.edu````, passwords
4. Log in as admin: A0123456, passwords, should say "Welcome, Admin"
5. Log in as instructor: I0000001, smelted, should say "Welcome, Instructor"
6. Log in as student: S0000001, thegoat, you should be directed to the student page

## Student Page

### Registering a Section

1. Lets fail to register for a section: CS301, 001, Spring, 2026 (Student does not have the prerequisite classes)
2. Lets properly register for a section: CS201, 001, Spring, 2026
3. Select the "View Discussion Boards" button. This should take you to the Discussion Boards page
4. Properly create a post: "hello"
5. Select the "Go Back" button until you returned to index.html
6. Log in as grader. ID: S0000004 and Password: bed_of_chaos
7. Select the "View Discussion Boards" button

### Discussion Boards

1. Select the "Delete" button next to the created post with content: "hello"
2. Select the "Go Back" button until you returned to index.html
3. Log in as student. ID: S0000001 and Password: thegoat
4. Select the "View Discussion Boards" button
5. Properly reply to a post with: "hello"
6. Select the "Go Back" button to go back to the student page

### Course Evaluation

1. Lets fail to input a course evaluation: 5, cool for CS201, 001, Spring, 2026 (class is still ongoing. Needs to be a past section)
2. Lets Properly input a course evaluation: 5, cool for CS101, 001, Fall, 2025. This should let you see your grade for that class
3. Lets fail to input a course evaluation: 5, cool for CS101, 001, Fall, 2025 (already submitted)
4. You are all done!
