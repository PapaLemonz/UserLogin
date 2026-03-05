<?php
/**
 * Signup Page View
 * 
 * This file displays the signup form to the user.
 * It also shows error messages stored in the session.
 */

// Start session to access session variables (for error messages)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get any error message from session
// This is set by AuthController::processSignup() if validation fails
$error = $_SESSION['error'] ?? null;

// Clear the error message so it doesn't show again on refresh
// This is called "flash messages" - they appear once then disappear
unset($_SESSION['error']);

// Get old form data so user doesn't have to retype everything
// This is set by the controller if validation fails
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Sign</title>
    <!-- Load the signup-specific CSS file -->
    <link rel="stylesheet" href="public/css/signup.css">
    <!-- Load Inter font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Load Font Awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="signup-page">
    <div class="signup-card">
        
        <!-- Header Section: Logo and Title -->
        <div class="signup-header">
            <div class="signup-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Create Account</h1>
            <p>Join us and start your journey today</p>
        </div>
        
        <!-- Social Signup Buttons (Google, Facebook, Apple) -->
        <!-- Note: These are currently just visual, not functional -->
        <div class="social-buttons">
            <button class="social-btn" type="button" title="Google">
                <i class="fab fa-google"></i>
            </button>
            <button class="social-btn" type="button" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </button>
            <button class="social-btn" type="button" title="Apple">
                <i class="fab fa-apple"></i>
            </button>
        </div>
        
        <!-- Divider between social and email signup -->
        <div class="social-divider">
            <span>or sign up with email</span>
        </div>
        
        <!-- ==================== ERROR MESSAGE ==================== -->
        <!-- Show error message if signup failed -->
        <?php if ($error): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.875rem;">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- ==================== SIGNUP FORM ==================== -->
        <!-- 
            action="signup-submit" - This URL is handled by Router.php
            method="POST" - Form data is sent securely in the request body
        -->
        <form class="signup-form" action="signup-submit" method="POST">
            
            <!-- Full Name Input Field -->
            <div class="form-group">
                <label for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="John Doe" 
                    required
                    autocomplete="name"
                    value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>"
                >
            </div>
            
            <!-- Email Address Input Field -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="name@example.com" 
                    required
                    autocomplete="email"
                    value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                >
            </div>
            
            <!-- Password Input Field -->
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Create a strong password (min 6 characters)" 
                    required
                    autocomplete="new-password"
                    minlength="6"
                >
            </div>
            
            <!-- Confirm Password Input Field -->
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Confirm your password" 
                    required
                    autocomplete="new-password"
                    minlength="6"
                >
            </div>
            
            <!-- Terms and Conditions Checkbox -->
            <div class="form-options" style="justify-content: flex-start;">
                <label class="checkbox-label">
                    <input type="checkbox" name="terms" id="terms" required>
                    <span>I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a></span>
                </label>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-signup">
                <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                Create Account
            </button>
        </form>
        
        <!-- Footer: Link to Login Page -->
        <div class="signup-footer">
            <p>Already have an account? <a href="login">Sign in</a></p>
        </div>
    </div>
</body>
</html>
