TASKORA – Smart Task Management System

TASKORA is a responsive task management web application developed to help users organize, track, and manage their daily activities efficiently.

Features

- Create new tasks with descriptions.
- View all saved tasks.
- Edit existing tasks.
- Delete tasks.
- Mark tasks as Pending or Completed.
- Set task categories and priorities.
- Search tasks by title or description.
- Filter tasks based on their status.
- Dashboard with task statistics.
- MySQL database integration.

Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP

Project Structure

taskora/
├── api/
│   └── tasks.php
├── config/
│   └── db.php
├── css/
│   └── style.css
├── js/
│   └── app.js
├── index.php
└── README.md

Database Setup

1. Open phpMyAdmin.
2. Create a database named "taskora_db".
3. Create a table named "tasks".
4. Configure the database connection in "config/db.php".

How to Run

1. Install and open XAMPP.

2. Start Apache and MySQL.

3. Place the project folder inside "htdocs".

4. Open the project using:
   
   "http://localhost/taskora/"

REST API

The application uses PHP REST API methods:

- GET – Retrieve tasks.
- POST – Create tasks.
- PUT – Update tasks.
- DELETE – Remove tasks.

Project Objective

The objective of TASKORA is to demonstrate frontend development, REST API integration, database connectivity, and responsive user interface design.
## Installation and Setup

1. Install XAMPP on your computer.
2. Start Apache and MySQL.
3. Create a database named `taskora_db` in phpMyAdmin.
4. Import the `database.sql` file into the database.
5. Open the project folder.
6. Copy `config/db.example.php` and rename the copy to `db.php`.
7. Update the database username and password in `config/db.php`.
8. Place the project inside the XAMPP `htdocs` folder.
9. Open your browser and visit:

   http://localhost/taskora/

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP