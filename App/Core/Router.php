<?php
namespace App\Core;

/**
 * Router - Handles all URL routing for the application
 * 
 * The router takes a URL and decides which controller and method to call.
 * Think of it like a traffic director - it sends requests to the right place.
 */
class Router {

    /**
     * Main routing method - called from index.php
     * 
     * @param string $url - The URL path (e.g., 'login', 'signup', 'home')
     * 
     * How it works:
     * 1. Get the URL from the browser
     * 2. Match it to a case in the switch statement
     * 3. Create the appropriate controller
     * 4. Call the right method on that controller
     */
    public function run($url) {
        
        // Remove any query strings from URL (e.g., ?id=1)
        // We only want the path part
        $url = parse_url($url, PHP_URL_PATH);
        
        // Remove trailing slash for consistency
        // 'login/' becomes 'login'
        $url = rtrim($url, '/');

        // ==================== ROUTING SWITCH ====================
        // Each case represents a different page or action in our app
        
        switch ($url) {
            
            // -------------------- HOME PAGE --------------------
            case 'home':
            case '':  // Empty URL also goes to home
                // Create PageController instance
                $controller = new \App\Controllers\PageController();
                // Call the home() method to show home page
                $controller->home();
                break;

            // -------------------- LOGIN ROUTES --------------------
            case 'login':
                // Show the login form (GET request)
                $controller = new \App\Controllers\AuthController();
                $controller->login();
                break;

            case 'login-submit':
                // Process the login form submission (POST request)
                // This is called when user clicks "Sign In" button
                $controller = new \App\Controllers\AuthController();
                $controller->processLogin();
                break;

            // -------------------- SIGNUP ROUTES --------------------
            case 'signup':
                // Show the signup form (GET request)
                $controller = new \App\Controllers\AuthController();
                $controller->signup();
                break;

            case 'signup-submit':
                // Process the signup form submission (POST request)
                // This is called when user clicks "Create Account" button
                $controller = new \App\Controllers\AuthController();
                $controller->processSignup();
                break;

            // -------------------- LOGOUT --------------------
            case 'logout':
                // Log out the user and clear session
                $controller = new \App\Controllers\AuthController();
                $controller->logout();
                break;

            // -------------------- DEFAULT / 404 --------------------
            default:
                // If URL doesn't match any case above, show home page
                // You could also show a 404 error page here
                $controller = new \App\Controllers\PageController();
                $controller->home();
                break;
        }
    }
}
