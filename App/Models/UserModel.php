<?php
namespace App\Models;

use PDO;
use App\Core\Database;

/**
 * UserModel - Handles all user-related database operations
 * 
 * This model represents the users table in the database
 * and provides methods to create, find, and validate users.
 */
class UserModel {
    
    // Private properties - can only be accessed within this class
    private $id;
    private $name;
    private $email;
    private $password;
    private $createdAt;

    /**
     * Constructor - Called when creating a new UserModel object
     * 
     * @param array $data - Associative array with user data (id, name, email, password, created_at)
     * 
     * Example:
     * $user = new UserModel([
     *     'name' => 'John',
     *     'email' => 'john@example.com',
     *     'password' => 'secret123'
     * ]);
     */
    public function __construct($data = []) {
        // ?? is the null coalescing operator - provides default value if key doesn't exist
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password = $data['password'] ?? '';
        $this->createdAt = $data['created_at'] ?? date('Y-m-d H:i:s');
    }

    // ==================== GETTER METHODS ====================
    // These methods allow us to access private properties from outside the class
    // This is called "encapsulation" - a key concept in Object-Oriented Programming

    /**
     * Get user ID
     * @return int|null
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Get user name
     * @return string
     */
    public function getName() {
        return $this->name;
    }

    /**
     * Get user email
     * @return string
     */
    public function getEmail() {
        return $this->email;
    }

    /**
     * Get account creation date
     * @return string
     */
    public function getCreatedAt() {
        return $this->createdAt;
    }

    // ==================== PASSWORD METHODS ====================

    /**
     * Hash and set the password
     * 
     * SECURITY: Never store plain text passwords!
     * password_hash() uses bcrypt algorithm to create a secure hash
     * The hash includes a random "salt" so same passwords have different hashes
     * 
     * @param string $password - Plain text password
     */
    public function setPassword($password) {
        // PASSWORD_DEFAULT uses the current strongest algorithm (currently bcrypt)
        // The resulting hash string includes the algorithm info and salt
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify a password against the stored hash
     * 
     * @param string $password - Plain text password to check
     * @return bool - True if password matches, false otherwise
     */
    public function verifyPassword($password) {
        // password_verify() extracts the salt from the hash and checks
        return password_verify($password, $this->password);
    }

    // ==================== DATABASE METHODS ====================

    /**
     * Save a new user to the database (INSERT)
     * 
     * @param PDO $db - Database connection object
     * @return bool - True if insert successful, false otherwise
     * 
     * SQL Query executed:
     * INSERT INTO users (name, email, password, created_at) 
     * VALUES ('John', 'john@example.com', 'hashed_password', '2024-01-01 12:00:00')
     */
    public function create(PDO $db) {
        // Prepare the SQL statement to prevent SQL injection attacks
        // :name, :email, etc. are placeholders that will be replaced with actual values
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, created_at)
            VALUES (:name, :email, :password, :created_at)
        ");

        // Execute the query with actual values
        // PDO automatically sanitizes these values to prevent SQL injection
        return $stmt->execute([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'created_at' => $this->createdAt
        ]);
    }

    /**
     * Find a user by their email address
     * 
     * @param PDO $db - Database connection object
     * @param string $email - Email to search for
     * @return UserModel|null - UserModel object if found, null if not found
     * 
     * This is a STATIC method - called on the class itself, not on an instance
     * Example: UserModel::findByEmail($db, 'test@example.com')
     */
    public static function findByEmail(PDO $db, $email) {
        // Prepare SELECT query with email placeholder
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        
        // Execute with email value
        $stmt->execute(['email' => $email]);
        
        // Fetch result as associative array
        // PDO::FETCH_ASSOC means return array with column names as keys
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // If user found, create and return UserModel object
        if ($data) {
            return new self($data);  // self refers to the current class (UserModel)
        }
        
        // Return null if no user found
        return null;
    }

    /**
     * Find a user by their ID
     * 
     * @param PDO $db - Database connection object
     * @param int $id - User ID to search for
     * @return UserModel|null - UserModel object if found, null if not found
     */
    public static function findById(PDO $db, $id) {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            return new self($data);
        }
        
        return null;
    }
}
