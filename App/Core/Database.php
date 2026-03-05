<?php

namespace App\Core;

use PDO;

/**
 * Database Class - Handles database connections
 * 
 * This class creates a connection to the MySQL database using PDO.
 * It's used by Models to interact with the database.
 */
class Database {

    // Database connection configuration
    private $host = "localhost";      // XAMPP runs MySQL on localhost
    private $db = "phpmyadmin";       // Your database name
    private $user = "root";           // Default XAMPP username
    private $pass = "";               // Default XAMPP password (empty)

    /**
     * Create and return a PDO database connection
     * 
     * @return PDO - Database connection object
     * 
     * This method is called by Models when they need to query the database.
     * Example: $db = new Database(); $connection = $db->connect();
     */
    public function connect() {

        // Create a new PDO connection
        // PDO is PHP's built-in database abstraction layer
        // It allows us to use the same code for different database types (MySQL, PostgreSQL, etc.)
        return new PDO(
            "mysql:host={$this->host};dbname={$this->db}",  // DSN: Data Source Name
            $this->user,                                     // Username
            $this->pass                                      // Password
        );
    }
}
