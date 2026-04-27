# Phase 2 Demo

This is how to set up and run the web-based database.

## Start services using XAMPP

### IF YOU HAVE DONE THESE STEPS BEFORE, JUST MAKE SURE YOU HAVE DONE THEM CORRECTLY IN ORDER FOR THE WEBSITE TO WORK. KEEP ALL PHASE 2 AND PHASE 3 FILES AND DIRECTORIES

Clone the repo: ````https://github.com/omartheone104/Team-7-Database-II-Project.git````

On Windows, install XAMPP, then open it ans start 'Apache' and 'MySQL'.

On macOS, open XAMPP (in Finder, go to Applications, then XAMPP, and open "manager-osx.app"). Select the "Manage Servers" tab and click the "Start All" button.

Note that the Apache service listens on 80, and the MySQL service listens on 3306. If these ports are already in use, the service will not be able to start. You need to kill the processes that occupy these ports and start the services again.

## Initialize Demo Database

Open ````http://localhost/phpmyadmin```` and you should see the phpMyAdmin panel. Click "new" in the sidebar and create a database named "db2". Then, you should see an entry named "db2" in the sidebar. Click the "db2" entry and select the "SQL" tab.

Copy content in ````sql/DB2-all.sql```` and paste it in the textfield in the "SQL" tab. Next, press the "Go" button at the bottom. You might have to do multiple pastes due to the size of the content. Make sure your copy of "db2" is the same in MySQL.

## Move Phase 2 to htdocs

The ````htdocs```` directory is the document root. It is where the web server looks for files to serve over HTTP. Find the XAMPP "htdocs" directory in your file system. On Windows, it can be ````C:\xampp\htdocs\```` (if you install it elsewhere, you need to find it by yourself). On macOS, it should be ````/Applications/XAMPP/xamppfiles/htdocs````.

Paste the ````phase2```` directory in the ````htdocs```` directory.

## Run Phase 2 Demo

Open the following URL in the browser: ````http://localhost/phase2/index.html````

You will see a login page. For all types of accounts to login, look at ````phase/dbii_user_data.txt````. If you want to retrieve login information, then provide an email that corresponds to the account you are trying to retrieve. If you want to reset your password, please, provide the accounts ID, email and new password to change it.

We created a step-by-step guide for going through each feature of this web-based database. Lets start!

If there are any problems when going through the steps. Create an issue and we will look into it. Thank you.

### Welcome Page

1. Open index.html
2. Lets say you forgot the admin credentials. You can enter ````admin@uml.edu```` in the Forget Info section, so you can remember it
3. Change the admin password. ID: A0123456, Email: ````admin@uml.edu````, New Password: passwords
4. Login in as admin. ID: A0123456, Password: passwords

## Admin Page

### Creating Sections

1. Lets fail to create a new section. Input CS101, 001, Spring, 2026, Ball, 201, TS03, 0. (same place same time as existing. New sections must have different time or different place to exist)
2. Lets properly make a new section: CS101, 001, Spring, 2026, Dandeneau, 101, TS03, 0
3. Lets fail to make a second section: CS101, 003, Spring, 2026, Ball, 201, TS03, 0 (too many timeslots used. Timeslots can only be used a maximum of two times)
4. Lets properly make a second section: CS101, 003, Spring, 2026, Ball, 201, TS01, 0

### Assigning Instructors

1. Lets fail to assign an instructor to a new section: I0000001, CS201, 001, Spring, 2026 (Instructor already assigned)
2. Lets fail to assign an instructor to a new section: I0000001, ECON101, 001, Spring, 2026 (Section already got an instructor)
3. Lets fail to assign an instructor to a new section: I0000001, CS101, 001, Spring, 2026 (not consecutive sections. For instructors to teach two classes both classes have to be consecutive)
4. Lets successfully assign an instructor to a new section: I0000001, CS101, 003, Spring, 2026
5. Lets fail to assign an instructor to a new section: I0000001, CS101, 001, Spring, 2026 (Instructors can only have teach a maximum of two classes)

### Assigning Teacher Assistants

1. Lets fail to assign a TA to a section: S0000019, ECON101, 002, Spring, 2026 (The student is not a PhD student)
2. Lets fail to assign a TA to a section: S0000023, ECON101, 001, Spring, 2026 (not enough students. A class must have more than 10 students in order to have TAs)
3. Lets properly assign a TA to a section: S0000023, ECON101, 002, Spring, 2026
4. Lets fail to assign a TA to a section: S0000023, CS301, 001, Fall, 2025 (Section is in the past. TAs can only be assigned to current or future sections)
5. Lets fail to assign a TA to a section: S0000026, ECON101, 002, Spring, 2026 (A different TA is in this class. Only one section can have a single TA and a TA can only grade a single section)
6. Lets fail to assign a TA to a section: S0000023, PHYS101, 001, Spring, 2026 (TA already in a different section)

### Assigning Graders

1. Lets fail to assign a grader to a section: S0000024, ECON101, 002, Spring, 2026 (not undergrad/masters)
2. Lets fail to assign a grader to a section: S0000002, ECON101, 001, Fall, 2025 (past section)
3. Lets fail to assign a grader to a section: S0000001, ECON101, 001, Spring, 2026 (not good enough grade. Grade must be A- or higher.)
4. Lets fail to assign a grader to a section: S0000001, CS101, 002, Spring, 2026 (The amount of people a section can have a grader must be between 5 and 10)
5. Lets properly assign a grader to a section: S0000002, ECON101, 001, Spring, 2026
6. Lets fail to assign a grader to a section: S0000003, ECON101, 001, Spring, 2026 (A different grader is grading this class. Only one section can have a single grader and a grader can only grade a single section)
7. Lets fail to assign a grader to a section: S0000002, CS201, 002, Spring, 2026 (already grading another class)
8. Select the "Go Back" button to return to index.html
9. Log in as instructor. ID: I0000001 and Password: smelted

## Instructor Page

### Check Advisees

1. Lets fail to check an advisee: S0000003 (not your advisee. Instructors can only view their own advisees)
2. Lets properly check an advisee: S0000001

### View Sections

1. Select the "View Sections" button. This should display all the sections that they have taught, including current rosters, past students' names and grades
2. Select the "Go Back" button to return to the index.html
3. Log in as student. ID: S0000001 and Password: thegoat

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
4. You are done with all the features
