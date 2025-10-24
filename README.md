**Abid, Ayesha 12300622**

**Title: EDUrecords**

**Project link:** https://mygit.th-deg.de/aa18622/database-project-edurecords

**Project ID:** 9981

**Project description:**
EDUrecords is a user-friendly web application designed to facilitate the seamless management of student, 
teacher, and course data. The system is equipped with an admin dashboard that empowers administrators to 
efficiently create, view, update, or delete records as needed. The application prioritizes simplicity, eliminating 
the need for a sign-up process and streamlining access for administrators. To get started, users can effortlessly 
sign in using the provided username and password in the Basic Usage section. This straightforward approach 
ensures a hassle-free experience, allowing administrators to focus on the essential task of maintaining accurate 
and organized educational records. Whether it's managing student and teacher information, or updating course 
details, EDUrecords simplifies the administrative process, promoting efficiency and accuracy in educational 
data management.


**Installation:**
EDUrecords, developed on Visual Studio version 1.85.1, boasts a robust infrastructure with a MariaDB 
database server configured at 127.0.0.1 via TCP/IP. The application is optimized for the MariaDB 10.4.28 
version from the mariadb.org binary distribution. Running on an Apache/2.4.56 (Win64) server with 
OpenSSL/1.1.1t and PHP/8.2.4, EDUrecords employs libmysql - mysqlnd 8.2.4 as the database client and is 
built with PHP version 8.2.4. The inclusion of phpMyAdmin version 5.2.1 further enhances the management 
capabilities of the database.
For a seamless code viewing experience, the installation prerequisites include XAMPP, while Visual Studio 
serves as the primary development environment. The installation process involves downloading the 
application folder in zip format from the provided link. Once downloaded, extracting all files into the main 
folder at xampp/htdocs is essential. For creating database open phpMyAdmin or open link http://127.0.0.1/phpmyadmin/ in browser create new database named "edurecordsdb" and import edurecordsdb.sql into the database.
Given that all application files are PHP-based, running the files requires the initiation of Apache and MySQL 
services through the XAMPP control panel. Post-installation, users can access the application through their 
preferred web browsers, as EDUrecords has been thoroughly tested on Microsoft Edge and Google Chrome.

**Basic Usage:**
To initiate the EDUrecords project first step is to start Apache and MySQL using the control panel of Xampp, after that users can begin by accessing the application through the provided links: 
http://127.0.0.1/database-project-edurecords-main/Homepage.php or http://localhost/database-project￾edurecords-main/Homepage.php Upon reaching the homepage, a comprehensive introduction to the 
application is presented.
To proceed beyond the homepage, a straightforward login process is required. Users can use the credentials 
'admin' for the username and 'ed@1724' for the password. Successful login grants users access to the 
application's dashboard, thoughtfully equipped with a menu on the left. This dashboard serves as the central 
hub for performing key operations, including creating, deleting, updating records, and seamlessly viewing 
data.

**Implementation of the Requests:**
As mentioned in projects requests the web application has an introduction (Homepage.php) and CRUD 
functionality is in the desktop of the app the files that contains reliant code are add_student, add_teacher, 
add_course, update_student, update_teacher, update_course, view_student, view_teacher, view_course and 
delete files for student, teacher and course. 

**Work done**
This project was done by single student.
