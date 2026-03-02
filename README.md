# php-mysql-student-crud
Student Record Management System built with PHP and MySQL, implementing full CRUD operations in a local XAMPP environment.
##  Project Overview

This project is a Student Record Management System developed as part of the Texlus Internship Project 1.

The application implements full CRUD (Create, Read, Update, Delete) functionality, allowing users to manage student records through a web interface.

Users can:
- Add new students
- View all student records
- Edit existing student information
- Delete student records with confirmation

The system connects PHP to a MySQL database and runs in a local server environment using XAMPP.


## Technologies Used

### Frontend
- HTML5 (Semantic Structure)
- CSS3 (Basic Styling)
- JavaScript (Form interaction & validation)

### Backend
- PHP (Procedural)

### Database
- MySQL

### Server Environment
- XAMPP (Apache & MySQL)

### Version Control
- Git & GitHub


## Database Structure

Database Name: `intern_crud_db`  
Table Name: `students`

### Table Fields

- 'id' – INT (Primary Key, Auto Increment)
- 'name' – VARCHAR(100)
- 'email' – VARCHAR(100)
- 'course' – VARCHAR(100)
- 'gender' – VARCHAR(10)
- 'created_at' – TIMESTAMP


## Features

- Create (Add Student)
- Read (View Students in Table)
- Update (Edit Student Details)
- Delete (Remove Student with Confirmation)
- Form Validation (Empty fields & basic email validation)
- Proper database interaction using SQL queries
- Clean and structured code


##  Concepts Applied

- CRUD Operations
- PHP-MySQL Connection
- SQL Queries (INSERT, SELECT, UPDATE, DELETE)
- Form Handling
- Server-Side Scripting
- Database Design
- Logical Application Flow
- Basic MVC Separation (without framework)


##  Installation & Setup Guide

To run this project locally:

1. Install XAMPP.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Copy the project folder into the `htdocs` directory.
4. Open phpMyAdmin.
5. Create a database named: 'intern_crud_db'
6. Import the provided '.sql` file into the database.
7. Open your browser and visit:

http://localhost/student-crud/


## Learning Outcome

Through this project, I strengthened my understanding of:

- Backend development with PHP
- Database integration with MySQL
- Handling form submissions
- Implementing full CRUD functionality
- Structuring a web application
- Working with a local development server (XAMPP)


## Possible Improvements

- Implement prepared statements for improved security
- Add search and filtering functionality
- Add pagination
- Improve UI using Bootstrap
- Add authentication (Login system)

## Author

Ganiyat  
Frontend & Backend Developer in Training  
Texlus Intern
