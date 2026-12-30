# PHP Login System

## Project Description
This project is a simple PHP-based Login System developed as a practical lab assignment. It allows users to register, log in, log out, and access a protected dashboard using PHP sessions and a MySQL database.

## Technologies Used
- PHP
- MySQL
- HTML
- JavaScript
- AJAX (Fetch API)
- XAMPP
- phpMyAdmin

## Features
1. User registration with username and password.
2. Secure password hashing using PHP `password_hash()`.
3. User login with password verification using `password_verify()`.
4. Session-based authentication.
5. Protected dashboard accessible only to logged-in users.
6. Logout functionality that destroys the active session.
7. Admin-only page access based on user roles.
8. Automatic session expiration after 15 minutes of inactivity.
9. Username indexing using a unique database constraint.
10. Remember Username functionality using cookies.

## Project Structure

```text
login-system/
│
├── db.php
├── auth.php
├── register.html
├── login.html
├── dashboard.php
├── admin.php
└── README.md
```

## Database Setup

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `login_system`.
4. Create the `users` table using the following SQL:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## How to Run the Project

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into:

   `C:\xampp\htdocs\`

4. Open your browser.
5. Visit:

   `http://localhost/login-system/register.html`

6. Register a new account.
7. Log in using your registered username and password.
8. Access the protected dashboard.

## Session Management

The system uses PHP sessions to maintain authenticated users.

- Sessions are destroyed when users log out.
- Inactive sessions expire after 15 minutes.
- Unauthenticated users are redirected to the login page.

## Security Measures

- Passwords are stored as secure hashes.
- Prepared SQL statements are used to prevent SQL injection.
- Passwords are verified using `password_verify()`.
- Session IDs are regenerated after successful login.
- Protected pages check user authentication.
- User roles control access to administrative pages.

## Student Information

- **Student** Name: Anab omar mohamed
- **Student ID:** C1230691
- **Course:** PHP & MySQL
- **Assignment:** PHP Login System Practical Lab

