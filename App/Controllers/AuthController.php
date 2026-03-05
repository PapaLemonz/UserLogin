<?php
namespace App\Controllers;

// Import the classes we need to use
use App\Core\Database;      // Database connection class
use App\Models\UserModel;   // User model for database operations
use PDO;                    // PHP Data Objects for database access

class AuthController {

    /**
     * Display the login page
     * This method is called when user visits /login
     */
    public function login() {
        $pageTitle = 'Login';
        $view = __DIR__ . "/../Views/login.php";
        require __DIR__ . "/../Views/layout.php";
    }

    /**
     * Display the signup page
     * This method is called when user visits /signup
     */
    public function signup() {
        $pageTitle = 'Sign Up';
        $view = __DIR__ . "/../Views/signup.php";
        require __DIR__ . "/../Views/layout.php";
    }

    /**
     * Process the login form submission
     * This method is called when user submits the login form (POST request)
     * 
     * Flow:
     * 1. Check if form was submitted via POST
     * 2. Get email and password from form
     * 3. Connect to database
     * 4. Find user by email
     * 5. Verify password
     * 6. Create session if valid
     * 7. Redirect to home page
     */
    public function processLogin() {
        // Start session to store user data after login
        // Session allows us to remember the user across different pages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if the form was submitted using POST method
        // This ensures we only process when user clicks the submit button
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Get the email and password from the form
            // $_POST is a superglobal array that contains all POST data
            $email = $_POST['email'] ?? '';      // ?? '' means if not set, use empty string
            $password = $_POST['password'] ?? '';

            // Basic validation: Check if fields are not empty
            if (empty($email) || empty($password)) {
                // Store error message in session to display on login page
                $_SESSION['error'] = "Please fill in all fields";
                // Redirect back to login page
                header("Location: login");
                exit(); // Stop script execution after redirect
            }

            try {
                // Create database connection
                // The Database class is in App\Config\db.php
                $db = new Database();
                $connection = $db->connect(); // Returns a PDO connection object

                // Find user by email using the UserModel
                // This queries the database: SELECT * FROM users WHERE email = ?
                $user = UserModel::findByEmail($connection, $email);

                // Check if user exists
                if ($user) {
                    // Verify the password
                    // password_verify() compares plain text with hashed password
                    // The hash was created when user signed up using password_hash()
                    if ($user->verifyPassword($password)) {
                        
                        // Password is correct! Create session for logged in user
                        // We store user info in $_SESSION to remember them
                        $_SESSION['user_id'] = $user->getId();
                        $_SESSION['user_name'] = $user->getName();
                        $_SESSION['user_email'] = $user->getEmail();
                        $_SESSION['logged_in'] = true;

                        // Success message (optional)
                        $_SESSION['success'] = "Welcome back, " . $user->getName() . "!";

                        // Redirect to home page after successful login
                        header("Location: home");
                        exit();

                    } else {
                        // Password is incorrect
                        $_SESSION['error'] = "Invalid password";
                        header("Location: login");
                        exit();
                    }
                } else {
                    // User with this email doesn't exist
                    $_SESSION['error'] = "User not found";
                    header("Location: login");
                    exit();
                }

            } catch (Exception $e) {
                // If database connection fails or any other error occurs
                $_SESSION['error'] = "Something went wrong. Please try again.";
                header("Location: login");
                exit();
            }
        }
    }

    /**
     * Process the signup form submission
     * This method is called when user submits the signup form (POST request)
     * 
     * Flow:
     * 1. Check if form was submitted via POST
     * 2. Get name, email, password from form
     * 3. Validate inputs
     * 4. Check if email already exists
     * 5. Hash password for security
     * 6. Save user to database
     * 7. Redirect to login page
     */
    public function processSignup() {
        // Start session for error/success messages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if form was submitted via POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Get form data
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // STEP 1: Basic Validation
            // Check if any field is empty
            if (empty($name) || empty($email) || empty($password)) {
                $_SESSION['error'] = "Please fill in all fields";
                header("Location: signup");
                exit();
            }

            // Check if passwords match
            if ($password !== $confirm_password) {
                $_SESSION['error'] = "Passwords do not match";
                // Store old form data so user doesn't have to retype
                $_SESSION['old'] = ['name' => $name, 'email' => $email];
                header("Location: signup");
                exit();
            }

            // Check password length (minimum 6 characters for security)
            if (strlen($password) < 6) {
                $_SESSION['error'] = "Password must be at least 6 characters long";
                $_SESSION['old'] = ['name' => $name, 'email' => $email];
                header("Location: signup");
                exit();
            }

            // Validate email format
            // filter_var() is a built-in PHP function for validation
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Please enter a valid email address";
                $_SESSION['old'] = ['name' => $name, 'email' => $email];
                header("Location: signup");
                exit();
            }

            try {
                // Create database connection
                $db = new Database();
                $connection = $db->connect();

                // STEP 2: Check if email already exists
                // We don't want duplicate accounts with same email
                $existingUser = UserModel::findByEmail($connection, $email);
                
                if ($existingUser) {
                    $_SESSION['error'] = "Email already registered. Please login.";
                    header("Location: login");
                    exit();
                }

                // STEP 3: Create new user
                // Prepare data array for UserModel constructor
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,  // Will be hashed in setPassword()
                    'created_at' => date('Y-m-d H:i:s')  // Current timestamp
                ];

                // Create UserModel instance
                $user = new UserModel($userData);
                
                // Hash the password for security
                // NEVER store plain text passwords in database!
                // password_hash() creates a secure hash using bcrypt algorithm
                $user->setPassword($password);

                // STEP 4: Save to database
                // The create() method executes INSERT SQL query
                $success = $user->create($connection);

                if ($success) {
                    // Account created successfully!
                    $_SESSION['success'] = "Account created successfully! Please login.";
                    header("Location: login");
                    exit();
                } else {
                    // Something went wrong with database insert
                    $_SESSION['error'] = "Failed to create account. Please try again.";
                    header("Location: signup");
                    exit();
                }

            } catch (Exception $e) {
                // Handle any database errors
                $_SESSION['error'] = "Something went wrong. Please try again.";
                header("Location: signup");
                exit();
            }
        }
    }

    /**
     * Logout the user
     * Clears session data and redirects to login page
     */
    public function logout() {
        // Start session to access session variables
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Clear all session data
        // session_unset() removes all session variables
        session_unset();
        
        // Destroy the session completely
        session_destroy();

        // Redirect to login page
        header("Location: login");
        exit();
    }
}
