# Sign In and Sign Up Implementation with MySQL

## Tasks
- [x] Update `App/Controllers/AuthController.php` - Add form processing methods with comments
- [x] Update `App/Core/Router.php` - Add POST routes with comments
- [x] Update `App/Views/login.php` - Add form action and error display with comments
- [x] Update `App/Views/signup.php` - Add form action and error display with comments
- [x] Create database setup instructions

## Learning Goals
- Understand how form data flows from View → Controller → Model → Database
- Learn about password hashing for security
- Learn about session management for user authentication
- Understand basic input validation

## Database Setup Required

### Step 1: Create the Database
Open phpMyAdmin and create a database named `phpmyadmin` (or update `App/Config/db.php` with your database name).

### Step 2: Create the Users Table
Run this SQL query in phpMyAdmin:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Step 3: Test the Application
1. Go to `http://localhost/Sign/signup` to create an account
2. Go to `http://localhost/Sign/login` to sign in
3. After login, you'll be redirected to the home page

## How It Works (Learning Guide)

### 1. Request Flow
```
Browser → Router → Controller → Model → Database
   ↑                                    ↓
   └────────── Response ← View ←───────┘
```

### 2. Key Concepts Explained

**Router (`App/Core/Router.php`)**
- Acts like a traffic director
- Decides which controller to call based on the URL
- Example: `login-submit` → `AuthController::processLogin()`

**Controller (`App/Controllers/AuthController.php`)**
- Handles the business logic
- Processes form data
- Talks to the Model to get/save data
- Sets session messages and redirects

**Model (`App/Models/UserModel.php`)**
- Represents the database table
- Contains methods to interact with database
- Handles password hashing and verification
- Uses PDO for secure database queries

**View (`App/Views/login.php`, `App/Views/signup.php`)**
- Displays the HTML to the user
- Shows error/success messages from session
- Contains the forms that submit to controllers

### 3. Security Features Implemented

1. **Password Hashing**: Passwords are never stored in plain text
   - `password_hash()` creates a secure hash
   - `password_verify()` checks passwords safely

2. **SQL Injection Protection**: Using PDO prepared statements
   - Placeholders like `:email` prevent SQL injection
   - User input is automatically sanitized

3. **XSS Protection**: Using `htmlspecialchars()`
   - Prevents malicious scripts in output
   - Applied to all user-displayed data

4. **Session Management**: Secure user authentication
   - Sessions store logged-in user data
   - `session_start()` initializes the session
   - `session_destroy()` logs out the user

### 4. Form Validation

**Signup Validation:**
- All fields required
- Password must be at least 6 characters
- Password and confirm password must match
- Email must be valid format
- Email must be unique (not already registered)

**Login Validation:**
- Email and password required
- Email must exist in database
- Password must match the stored hash

### 5. Flash Messages

Error and success messages are stored in `$_SESSION` and displayed once, then cleared. This is called the "flash message" pattern.

Example flow:
1. User submits form with invalid data
2. Controller sets `$_SESSION['error'] = "Invalid password"`
3. Controller redirects back to login page
4. View checks for `$_SESSION['error']` and displays it
5. View unsets the error so it won't show again on refresh
