# Phase 2 Demo

This is how to set up and run the web-based database.

## Start services using XAMPP

Clone the repo: ````https://github.com/omartheone104/Team-7-Database-II-Project.git````

On Windows, install XAMPP, then open it ans start 'Apache' and 'MySQL'.

On macOS, open XAMPP (in Finder, go to Applications, then XAMPP, and open "manager-osx.app"). Select the "Manage Servers" tab and click the "Start All" button.

Note that the Apache service listens on 80, and the MySQL service listens on 3306. If these ports are already in use, the service will not be able to start. You need to kill the processes that occupy these ports and start the services again.

## Initialize Demo Database

Open ````http://localhost/phpmyadmin```` and you should see the phpMyAdmin panel. Click "new" in the sidebar and create a database named "db2". Then, you should see an entry named "db2" in the sidebar. Click the "db2" entry and select the "SQL" tab.

Copy content in ````sql/DB2-all.sql```` and paste it in the textfield in the "SQL" tab. Next, press the "Go" button at the bottom. You might have to do multiple pastes due to the size of the content.

## Move PHP script to htdocs

The ````htdocs```` directory is the document root. It is where the web server looks for files to serve over HTTP. Find the XAMPP "htdocs" directory in your file system. On Windows, it can be ````C:\xampp\htdocs\```` (if you install it elsewhere, you need to find it by yourself). On macOS, it should be ````/Applications/XAMPP/xamppfiles/htdocs````.

Paste the ````phase2```` directory in the ````htdocs```` directory.

## Run Phase 2 Demo

Open the following URL in the browser: ````http://localhost/phase2/index.html````

You will see a login page. For all types of accounts to login, look at ````phase/dbii_user_data.txt````. If you want to retrieve login information, then provide an email that corresponds to the account you are trying to retrieve. If you want to reset your password, please, provide the accounts ID, email and new password to change it.

## Student Page

As a student, you can

## Admin Page

As an admin, you can

## Instructor Page

As an instructor, you can

## Team Members

Omar Aly and Bennett Porter
