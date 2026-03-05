<?php
namespace App\Controllers;

use App\Models\PageModel;

/**
 * PageController - Handles regular pages (home, about, etc.)
 * 
 * This controller manages pages that don't require authentication
 * but can show different content for logged-in users.
 */
class PageController {

    /**
     * Display the home page
     * 
     * This method:
     * 1. Starts the session to check if user is logged in
     * 2. Gets user data from session if available
     * 3. Loads the home view with user data
     */
    public function home() {
        
        // Start session to check if user is logged in
        // session_status() checks if session is already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get user data from session
        // If user is logged in, these will be set
        // If not logged in, they will be null
        $user = [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_name'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'logged_in' => $_SESSION['logged_in'] ?? false
        ];

        // Get any success message from session (e.g., after login)
        $success = $_SESSION['success'] ?? null;
        
        // Clear the success message so it doesn't show again on refresh
        // This is called a "flash message" - shows once then disappears
        unset($_SESSION['success']);

        // Set page title for the layout
        $pageTitle = 'Home';

        // Load the view
        // We pass $user and $success variables to the view
        // The view can use these to show personalized content
        $view = __DIR__ . "/../Views/home.php";
        require __DIR__ . "/../Views/layout.php";
    }
}
