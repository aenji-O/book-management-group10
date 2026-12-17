BOOK MANAGEMENT SYSTEM

A lightweight web-based Book Management System built with PHP, MySQL, and Docker. It allows a librarian or administrator to manage library records—adding, viewing, searching, filtering, updating, and deleting books, as well as managing book categories.

TEAM MEMBERS & ROLES

Member: ODVINA, ANGIE T.
Role: Project Lead / Repo Maintainer & QA / Documentation
Responsibilities: Repository setup, branch protection, GitHub Issues & Projects board, Categories feature, QA testing, README.md

Member: OLALIA, ROBE CHOLO G.
Role: Frontend / UI Developer
Responsibilities: Main layout (index.php), forms, tables, CSS styling, validation, Search & Filter UI/logic

Member: OLANGO, YESHABELLE M.
Role: DevOps / Docker Engineer & Backend Developer
Responsibilities: Dockerfile, docker-compose.yml, .env.example, Add Book and Edit Book features

Member: REGIO, SHEENA MAE
Role: Database Engineer & Backend Developer
Responsibilities: Database schema (database/init.sql), seed data, src/config/db.php, List Books and Delete Book features

TECH STACK

* Backend: PHP 8.2 (Apache) with PDO / MySQLi prepared statements
* Database: MySQL 8.0
* Database Management: phpMyAdmin
* Containerization: Docker & Docker Compose
* Version Control & Collaboration: Git & GitHub (Issues, Projects, Pull Requests)

FOLDER STRUCTURE

book-management/
├── docker-compose.yml
├── Dockerfile
├── .env.example
├── .gitignore
├── PLAN.md
├── README.md
├── database/
│   └── init.sql
└── src/
    ├── config/
    │   └── db.php
    ├── books/
    │   ├── add.php
    │   ├── list.php
    │   ├── edit.php
    │   └── delete.php
    ├── categories/
    │   ├── add.php
    │   └── list.php
    ├── assets/
    │   ├── css/
    │   └── js/
    └── index.php

SETUP & INSTALLATION

Prerequisites:
* Docker and Docker Compose installed on your machine
* Git

Running the Application:

1. Clone the repository:
   git clone https://github.com/aenji-O/book-management-group10
   cd book-management-group10

2. Create your environment file:
   cp .env.example .env
   (Note: Update values in .env if needed. Never commit .env to GitHub.)

3. Build and start the containers:
   docker compose up -d --build
   (This starts the PHP-Apache server, initializes the MySQL database using database/init.sql, and launches phpMyAdmin with no manual database setup required.)

4. Access the services:
   * Book Management App: http://localhost:8080
   * phpMyAdmin: http://localhost:8081

FEATURES & SCREENSHOTS

1. List Books & Search / Filter
   Displays all books stored in the database, with search by title or author and filtering by category.
   ![List and search books](screenshots/list-search-books.png)

2. Add Book
   Form to add a new book (Title, Author, ISBN, Category, Year Published, Quantity).
   ![Add book](screenshots/add-book.png)

3. Edit Book
   Form to update an existing book's details.
   ![Edit book](screenshots/edit-book.png)

4. Delete Book
   Removes a selected book record after user confirmation.
   ![Delete book](screenshots/delete-book.png)

5. Manage Categories
   Allows adding new categories and listing existing categories stored in the categories table.
   ![Manage categories](screenshots/manage-categories.png)

MERGE CONFLICT LOG

As part of our collaborative Git workflow, we intentionally created, resolved, and verified a merge conflict:

* File & Location: src/index.php (Page header/title line)
* Branches Involved: feature/ui-layout and feature/categories
* Cause: Two members modified the same line in src/index.php on separate branches. After merging the first Pull Request into main, the second Pull Request reported a merge conflict.
* Resolution Steps:
  1. Checked out the second feature branch locally (git checkout feature/feature/categories).
  2. Pulled the latest main (git pull origin main).
  3. Resolved the conflict markers (<<<<<<<, =======, >>>>>>>) in src/index.php, keeping the intended header code.
  4. Staged, committed (git commit -m "Resolve merge conflict in index.php"), and pushed the updated branch to complete the Pull Request.

Merge Conflict Evidence:
1. Conflict Encountered:
   ![Merge conflict before](screenshots/merge-conflict-before.png)
2. Resolved Code & Commit:
   ![Merge conflict after](screenshots/merge-conflict-after.png)