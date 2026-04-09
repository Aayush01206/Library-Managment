# Library Management System

A complete full-stack Library Management System built with **PHP** (core, no frameworks), **MySQL**, **HTML**, **CSS**, and **Bootstrap 5**.

## Features

- **Admin Authentication**: Secure login/logout with session management
- **Dashboard**: Statistics overview with Bootstrap cards (Total Books, Students, Issued, Returned, Available)
- **Book Management**: Add, edit, delete, search books with quantity tracking
- **Student Management**: Add, edit, delete, search students
- **Book Issue System**: Issue books to students with dropdown selection and automatic quantity update
- **Book Return System**: Return books with automatic quantity restoration
- **Reports**: View issued, returned, and overdue books with filtering by status and date
- **Responsive Design**: Fully mobile-friendly with Bootstrap 5 components

## Project Structure

```
library/
├── admin/                  # Admin panel pages
│   ├── login.php          # Admin login
│   ├── logout.php         # Admin logout
│   ├── dashboard.php      # Statistics dashboard
│   ├── manage_books.php   # Book list with search/delete
│   ├── add_book.php       # Add new book form
│   ├── edit_book.php      # Edit book form
│   ├── manage_students.php # Student list with search/delete
│   ├── add_student.php    # Add new student form
│   ├── edit_student.php   # Edit student form
│   ├── issue_book.php     # Issue book to student
│   ├── return_book.php    # Return issued book
│   └── reports.php        # View reports
├── assets/
│   └── css/
│       └── style.css      # Custom styles
├── includes/
│   ├── db.php             # Database connection
│   ├── header.php         # Reusable admin header
│   └── footer.php         # Reusable admin footer
├── database/
│   └── library_db.sql     # Database SQL file
├── index.php              # Landing page
└── README.md              # This file
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP (recommended for Windows)

## Installation with XAMPP

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with Apache and MySQL components
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Set Up Project
1. Navigate to XAMPP's htdocs folder:
   ```
   C:\xampp\htdocs\
   ```

2. Copy the entire `library` project folder to htdocs:
   ```
   C:\xampp\htdocs\library\
   ```

### Step 3: Create Database
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click on "Import" tab
3. Click "Choose File" and select: `C:\xampp\htdocs\library\database\library_db.sql`
4. Click "Go" to import the database

### Step 4: Access the Application
1. Open your browser
2. Go to: http://localhost/library/
3. Click "Admin Login" or go directly to: http://localhost/library/admin/login.php

**Default Login Credentials:**
- Email: `admin@library.com`
- Password: `admin123`

## Manual Database Setup (Alternative)

If you prefer to set up the database manually:

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named: `library_db`
3. Run this SQL:

```sql
-- Create database
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- Admins table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: admin123)
INSERT INTO `admins` (`name`, `email`, `password`) VALUES 
('Administrator', 'admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Books table
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `isbn` VARCHAR(20) NOT NULL UNIQUE,
  `quantity` INT(11) NOT NULL DEFAULT 1,
  `available_quantity` INT(11) NOT NULL DEFAULT 1,
  `added_date` DATE NOT NULL DEFAULT CURRENT_DATE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Issued books table
CREATE TABLE IF NOT EXISTS `issued_books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `book_id` INT(11) NOT NULL,
  `student_id` INT(11) NOT NULL,
  `issue_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `status` ENUM('issued', 'returned') NOT NULL DEFAULT 'issued',
  PRIMARY KEY (`id`),
  KEY `book_id` (`book_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `fk_issued_books_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_issued_books_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Database Configuration

If your MySQL credentials differ from the default (root / no password), edit the database configuration file:

File: `includes/db.php`

```php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');  // Your MySQL username
define('DB_PASSWORD', '');       // Your MySQL password
define('DB_NAME', 'library_db');
```

## Usage Guide

### Admin Dashboard
- View statistics: Total books, students, issued, returned, available
- See recently issued books and overdue books
- Quick links to all management functions

### Managing Books
1. Go to **Manage Books** from the sidebar
2. Click **Add New Book** to add books
3. Use search to find specific books
4. Click edit/delete icons to modify or remove books
5. Quantity is automatically managed when books are issued/returned

### Managing Students
1. Go to **Manage Students** from the sidebar
2. Click **Add New Student** to register students
3. Use search to find students
4. Edit or delete students as needed

### Issuing Books
1. Go to **Issue Book** from the sidebar
2. Select a book from the dropdown (only shows books with available stock)
3. Select a student from the dropdown
4. Set the return date
5. Click "Issue Book"
6. Available quantity automatically decreases

### Returning Books
1. Go to **Return Book** from the sidebar
2. Select the issued book from the list
3. Click "Return Selected Book"
4. Book status updates to "returned" and quantity is restored

### Viewing Reports
1. Go to **Reports** from the sidebar
2. Filter by status (All, Issued, Returned, Overdue)
3. Filter by date range
4. Print reports using the print button

## Security Features

- **Password Hashing**: Admin passwords are hashed using bcrypt
- **Prepared Statements**: All database queries use PDO prepared statements to prevent SQL injection
- **Session Management**: Secure session handling with proper logout
- **Input Validation**: All form inputs are validated and sanitized
- **CSRF Protection**: Session-based authentication for all admin actions

## Technical Details

- **Backend**: Core PHP (no frameworks)
- **Database**: MySQL with PDO
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Icons**: Bootstrap Icons
- **Responsive**: Mobile-first design with Bootstrap grid system

## Troubleshooting

### Cannot connect to database
- Check if MySQL is running in XAMPP Control Panel
- Verify database credentials in `includes/db.php`
- Ensure the database `library_db` exists

### 404 Not Found errors
- Make sure the project folder is correctly placed in `C:\xampp\htdocs\library\`
- Check that Apache is running in XAMPP Control Panel

### Session not working
- Ensure no output before `session_start()` calls
- Check PHP session configuration in `php.ini`

## License

This project is open source and free to use for educational purposes.

## Credits

Built with:
- [Bootstrap 5](https://getbootstrap.com/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [PHP](https://www.php.net/)
- [MySQL](https://www.mysql.com/)
