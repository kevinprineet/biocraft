# BioCraft – Online Bio-data Builder

A web application to create, customize, manage and download professional bio-data as PDF.
Built with HTML5, CSS3, JavaScript, jQuery, PHP and MySQL.

## Features
- User registration, login and logout with PHP sessions
- Dashboard to create, view, edit and delete bio-data
- Dynamic education and project entries
- 3 templates (Classic, Modern, Elegant) with font, size, colour, background and alignment options
- Live preview while typing
- PDF download using Dompdf
- Profile photo upload and preview
- Completeness indicator, CGPA calculator, last-login display and print mode
- Security: hashed passwords, prepared statements, CSRF tokens, server-side validation, safe uploads, user-level access control

## Tech Stack
HTML5 · CSS3 · JavaScript · jQuery · PHP 8 · MySQL · Dompdf · XAMPP

## Setup (XAMPP)
1. Install XAMPP and start **Apache** and **MySQL**.
2. Clone or download this repository into `C:\xampp\htdocs\biocraft`.
3. Open `http://localhost/phpmyadmin`, click **Import**, choose `database.sql`, then **Go**.
4. Copy `config/database.sample.php` to `config/database.php` and set your MySQL username and password if needed.
5. In the project folder, run `composer install` to install Dompdf.
6. In `C:\xampp\php\php.ini`, enable `extension=gd`, `extension=mbstring` and `extension=fileinfo`, then restart Apache.
7. Make sure an `uploads/` folder exists.
8. Open `http://localhost/biocraft/`.

## Project Structure
```
biocraft/
├── index.php, register.php, login.php, logout.php
├── dashboard.php, create.php, edit.php, save.php, delete.php
├── preview.php, download.php, database.sql
├── config/        database connection
├── includes/      auth, header, footer, helpers, form, render
├── templates/     classic, modern, elegant
├── assets/        css and js
└── uploads/       profile photos
```

## Screenshots
Add screenshots here, for example:
![Dashboard](screenshots/dashboard.png)


## Author
[Your name], [USN], [College], VTU

## Live Demo
[Add your deployment link, or remove this section]
