# 🔐 PHP MVC Authentication System

A complete, educational PHP authentication system built with a custom MVC (Model-View-Controller) architecture. This project demonstrates modern PHP development practices including secure password hashing, PDO database operations, session management, and clean URL routing.

![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)
![License](https://img.shields.io/badge/License-MIT-green)
![MVC](https://img.shields.io/badge/Architecture-MVC-orange)

## 📚 Table of Contents

- [Features](#features)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [How It Works](#how-it-works)
- [Code Walkthrough](#code-walkthrough)
- [Security Features](#security-features)
- [Learning Resources](#learning-resources)

## ✨ Features

- **🔒 Secure Authentication**
  - Password hashing with bcrypt
  - Session-based login persistence
  - Protected routes with session validation

- **📝 User Management**
  - User registration with validation
  - Login/logout functionality
  - Email uniqueness verification

- **🏗️ MVC Architecture**
  - Clean separation of concerns
  - Reusable components
  - Easy to extend and maintain

- **🎨 Modern UI**
  - Responsive design
  - Font Awesome icons
  - Clean, intuitive interface

## 📁 Project Structure

```
Sign/
├── 📄 index.php              # Application entry point
├── 📄 .htaccess             # URL rewriting rules
├── 📁 App/
│   ├── 📁 Config/
│   │   └── 📄 db.php        # Database configuration
│   ├── 📁 Controllers/
│   │   ├── 📄 AuthController.php    # Login/Signup/Logout logic
│   │   ├── 📄 LoginController.php   # (Alternative login controller)
│   │   └── 📄 PageController.php    # Static pages
│   ├── 📁 Core/
│   │   ├── 📄 Database.php  # Database connection class
│   │   └── 📄 Router.php    # URL routing system
│   ├── 📁 Models/
│   │   ├── 📄 UserModel.php # User data and database operations
│   │   └── 📄 PageModel.php # Page data model
│   └── 📁 Views/
│       ├── 📄 login.php     # Login page template
│       ├── 📄 signup.php    # Signup page template
│       ├── 📄 home.php      # Home page template
│       └── 📄 layout.php    # Base layout template
└── 📁 public/
    ├── 📁 css/
    │   ├── 📄 auth.css      # Authentication styles
    │   ├── 📄 login.css     # Login page styles
    │   ├── 📄 signup.css    # Signup page styles
    │   └── 📄 layout.css    # Layout styles
    └── 📁 js/               # JavaScript files
```

## 🚀 Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL/MariaDB database
- Apache web server (XAMPP, WAMP, or LAMP)
- Web browser

### Step-by-Step Setup

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/Sign.git
   cd Sign
   ```

2. **Configure Database**
   
   Open `App/Core/Database.php` and update the credentials:
   ```php
   private $host = "localhost";      // Your database host
   private $db = "your_database";    // Your database name
   private $user = "root";           // Your database username
   private $pass = "";               // Your database password
   ```

3. **Create Database Table**
   
   Run this SQL query in phpMyAdmin or MySQL CLI:
   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

4. **Configure Apache**
   
   Ensure your Apache server has `mod_rewrite` enabled. The `.htaccess` file handles URL rewriting.

5. **Access the Application**
   
   Open your browser and navigate to:
   ```
   http://localhost/Sign/
   ```

## 🔧 How It Works

### Request Flow

```
1. User visits /login
        ↓
2. .htaccess rewrites to index.php?url=login
        ↓
3. index.php initializes autoloader
        ↓
4. Router.php matches 'login' to AuthController::login()
        ↓
5. AuthController loads the login.php view
        ↓
6. User sees the login form
```

### Authentication Flow

```
SIGNUP:
User submits form → processSignup() → Validate inputs → 
Check email exists → Hash password → Insert to DB → 
Redirect to login

LOGIN:
User submits form → processLogin() → Find user by email → 
Verify password → Create session → Redirect to home

LOGOUT:
User clicks logout → logout() → Destroy session → 
Redirect to login
```

## 💻 Code Walkthrough

### 1. Entry Point (index.php)

The `index.php` file is the heart of the application:

```php
// Define constants for paths
define('ROOT', __DIR__ . '/');
define('BASE_URL', '/');

// Autoloader - automatically loads classes
spl_autoload_register(function ($class) {
    $class = str_replace("App\\", "", $class);
    $class = str_replace("\\", "/", $class);
    $file = ROOT . "App/" . $class . ".php";
    if (file_exists($file)) {
        require_once $file;
    }
});

// Initialize router
$router = new Router();
$router->run($url);
```

**Key Concepts:**
- **Autoloader**: Automatically includes class files when they're used
- **Namespaces**: Organizes code and prevents naming conflicts
- **Constants**: Define reusable configuration values

### 2. Router (App/Core/Router.php)

The router acts like a traffic director:

```php
public function run($url) {
    switch ($url) {
        case 'login':
            $controller = new \App\Controllers\AuthController();
            $controller->login();
            break;
            
        case 'login-submit':
            $controller = new \App\Controllers\AuthController();
            $controller->processLogin();
            break;
            
        // ... more routes
    }
}
```

**How Routing Works:**
1. URL is sanitized and cleaned
2. Switch statement matches URL to controller action
3. Controller is instantiated
4. Appropriate method is called

### 3. Controller (App/Controllers/AuthController.php)

Controllers handle the business logic:

```php
class AuthController {
    public function login() {
        // Show login form
        $pageTitle = 'Login';
        $view = __DIR__ . "/../Views/login.php";
        require __DIR__ . "/../Views/layout.php";
    }
    
    public function processLogin() {
        // Handle form submission
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Validate and authenticate...
        }
    }
}
```

**Controller Responsibilities:**
- Receive input from user
- Call models to fetch/save data
- Process business logic
- Load appropriate views

### 4. Model (App/Models/UserModel.php)

Models represent data and database operations:

```php
class UserModel {
    private $id;
    private $name;
    private $email;
    private $password;
    
    public function setPassword($password) {
        // Hash password using bcrypt
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
    
    public function verifyPassword($password) {
        // Verify against stored hash
        return password_verify($password, $this->password);
    }
    
    public static function findByEmail(PDO $db, $email) {
        // Static method to find user
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $data ? new self($data) : null;
    }
}
```

**Model Concepts:**
- **Encapsulation**: Private properties with public getters
- **Static Methods**: Called on class, not instance
- **Password Security**: Always hash passwords, never store plain text
- **Prepared Statements**: Prevent SQL injection

### 5. View (App/Views/login.php)

Views handle presentation:

```php
// Start session for flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get messages
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;

// Clear messages (flash pattern)
unset($_SESSION['error']);
unset($_SESSION['success']);
?>

<!-- HTML form -->
<form action="login-submit" method="POST">
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Sign In</button>
</form>
```

**View Patterns:**
- **Flash Messages**: Show once, then delete
- **HTML Escaping**: `htmlspecialchars()` prevents XSS
- **Form Actions**: Point to router URLs
- **Required Attributes**: Client-side validation

### 6. Database (App/Core/Database.php)

Database connection using PDO:

```php
class Database {
    private $host = "localhost";
    private $db = "phpmyadmin";
    private $user = "root";
    private $pass = "";
    
    public function connect() {
        return new PDO(
            "mysql:host={$this->host};dbname={$this->db}",
            $this->user,
            $this->pass
        );
    }
}
```

**PDO Benefits:**
- Database abstraction (works with MySQL, PostgreSQL, etc.)
- Prepared statements for security
- Object-oriented interface
- Error handling support

## 🔒 Security Features

### 1. Password Hashing

```php
// NEVER do this:
$password = $_POST['password']; // ❌ Storing plain text

// ALWAYS do this:
$hashed = password_hash($_POST['password'], PASSWORD_DEFAULT); // ✅ Secure
```

- Uses bcrypt algorithm (currently strongest)
- Includes random salt automatically
- One-way hashing (can't be reversed)

### 2. SQL Injection Prevention

```php
// ❌ Vulnerable to SQL injection:
$query = "SELECT * FROM users WHERE email = '$email'";

// ✅ Safe with prepared statements:
$stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
```

### 3. XSS Prevention

```php
// ❌ Vulnerable to XSS:
echo $userInput; 

// ✅ Safe with escaping:
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
```

### 4. Session Security

```php
// Regenerate session ID after login
session_regenerate_id(true);

// Set secure session parameters
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
```

## 📖 Learning Resources

### PHP Concepts Used

| Concept | Description | File |
|---------|-------------|------|
| **Namespaces** | Organize code, prevent conflicts | All class files |
| **Autoloading** | Automatic class inclusion | `index.php` |
| **PDO** | Database abstraction layer | `Database.php` |
| **Sessions** | Persist user data across pages | `AuthController.php` |
| **Static Methods** | Class-level functionality | `UserModel.php` |
| **Encapsulation** | Private properties, public getters | `UserModel.php` |
| **MVC Pattern** | Separation of concerns | Entire project |

### Key PHP Functions

```php
// String/Array
str_replace()      // Replace text in string
filter_var()       // Sanitize/validate data
htmlspecialchars() // Escape HTML entities

// Database
password_hash()      // Hash passwords
password_verify()    // Check passwords
PDO::prepare()       // Prepare SQL statements
PDO::execute()       // Execute prepared statements

// Session
session_start()      // Initialize session
$_SESSION[]          // Store session data
session_destroy()    // Clear session

// HTTP
header()             // Send HTTP headers
exit() / die()       // Stop script execution
```

### Common HTTP Status Codes

| Code | Meaning | Usage |
|------|---------|-------|
| 200 | OK | Successful request |
| 301/302 | Redirect | Page redirection |
| 404 | Not Found | Page doesn't exist |
| 500 | Server Error | Application error |

## 🎯 Extension Ideas

Want to expand this project? Here are some ideas:

1. **Email Verification**
   - Send verification emails on signup
   - Verify email before allowing login

2. **Password Reset**
   - "Forgot password" functionality
   - Email reset links with tokens

3. **User Roles**
   - Admin, User, Guest roles
   - Role-based access control

4. **Remember Me**
   - Persistent login with cookies
   - Secure token storage

5. **API Version**
   - JSON API endpoints
   - JWT authentication

6. **Profile Management**
   - Edit profile information
   - Change password
   - Upload avatar

## 🤝 Contributing

Contributions are welcome! This is a learning project, so improvements that make it more educational are especially appreciated.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Built for educational purposes
- Inspired by modern PHP frameworks (Laravel, Symfony)
- Thanks to the PHP community for best practices

---

**Happy Learning! 🚀**

If you found this tutorial helpful, please ⭐ star the repository!
