# 📚 BookStack - Full-Stack Library System (Phase: MVP)

A modern, responsive Library Management System built with a **Glassmorphism UI**. This project serves as a technical demonstration of full-stack integration using PHP and relational MySQL databases.

## 🧪 Current Project Status: Experimental/MVP
The core engine is fully functional, including:
* **User Authentication:** Sign-up/Login logic with session persistence.
* **Relational Database:** A linked system where specific users can claim books to their own accounts.
* **Dynamic UI:** A "Glass-styled" interface designed for a premium user experience.

## 🛠️ Architecture & Tech Stack
* **Backend:** PHP 8.x (Session handling, MySQLi integration)
* **Database:** MySQL (Users & User_Actions tables)
* **Frontend:** HTML5 & CSS3 (Custom Glassmorphism styling)
* **Environment:** Developed and tested on XAMPP

## 📊 Database Setup
Since this is an experimental build, the `books` table is currently initialized but may be empty. To view the app's functionality:
1. Import `db_schema.sql` into phpMyAdmin.
2. Manually add a few rows to the `books` table to see the **Explore** page come to life.
3. Registered users can then interact with these items via the **Reading List** and **Favorites** functions.

## 🚀 Installation
1. Clone this repository into your `htdocs` folder.
2. Import `db_schema.sql` into your MySQL server.
3. Open `localhost/mybooks/login.php` to start the experience.