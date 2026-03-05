<?php
/**
 * Home Page View
 * 
 * This view displays the home page content.
 * It shows different content based on whether user is logged in or not.
 */

// Check if user is logged in
// $user array is passed from PageController::home()
$isLoggedIn = $user['logged_in'] ?? false;
$userName = $user['name'] ?? null;
?>

<!-- ==================== SUCCESS MESSAGE ==================== -->
<!-- Show success message after login (e.g., "Welcome back, John!") -->
<?php if ($success): ?>
    <div class="alert alert-success" style="background: #d1fae5; color: #059669; padding: 16px; border-radius: 8px; margin-bottom: 24px; font-size: 1rem; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<!-- ==================== LOGGED IN USER CONTENT ==================== -->
<?php if ($isLoggedIn): ?>
    
    <!-- Welcome message for logged in users -->
    <div class="welcome-section" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; padding: 40px; border-radius: 16px; margin-bottom: 32px;">
        <h1 style="font-size: 2rem; margin-bottom: 12px; font-weight: 600;">
            Welcome, <?php echo htmlspecialchars($userName); ?>! 👋
        </h1>
        <p style="font-size: 1.125rem; opacity: 0.9;">
            You have successfully logged in. This is your personalized home page.
        </p>
    </div>

    <!-- User Info Card -->
    <div class="user-info-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; margin-bottom: 16px; color: #1f2937; font-weight: 600;">
            <i class="fas fa-user-circle" style="margin-right: 8px; color: #4f46e5;"></i>
            Your Account Information
        </h3>
        <div style="display: grid; gap: 12px; color: #4b5563;">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($userName); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; text-align: center;">
            <i class="fas fa-home" style="font-size: 2rem; color: #4f46e5; margin-bottom: 12px;"></i>
            <h4 style="color: #1f2937; margin-bottom: 4px;">Dashboard</h4>
            <p style="color: #6b7280; font-size: 0.875rem;">View your dashboard</p>
        </div>
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; text-align: center;">
            <i class="fas fa-cog" style="font-size: 2rem; color: #4f46e5; margin-bottom: 12px;"></i>
            <h4 style="color: #1f2937; margin-bottom: 4px;">Settings</h4>
            <p style="color: #6b7280; font-size: 0.875rem;">Manage your account</p>
        </div>
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; text-align: center;">
            <i class="fas fa-sign-out-alt" style="font-size: 2rem; color: #ef4444; margin-bottom: 12px;"></i>
            <h4 style="color: #1f2937; margin-bottom: 4px;">
                <a href="logout" style="color: #ef4444; text-decoration: none;">Logout</a>
            </h4>
            <p style="color: #6b7280; font-size: 0.875rem;">Sign out of your account</p>
        </div>
    </div>

<!-- ==================== GUEST USER CONTENT ==================== -->
<?php else: ?>
    
    <!-- Welcome message for guests (not logged in) -->
    <div class="guest-welcome" style="text-align: center; padding: 60px 20px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 16px; color: #1f2937; font-weight: 700;">
            Welcome to Our App! 🚀
        </h1>
        <p style="font-size: 1.125rem; color: #6b7280; margin-bottom: 32px; max-width: 600px; margin-left: auto; margin-right: auto;">
            This is a simple PHP application with user authentication. 
            Sign up or log in to see your personalized dashboard.
        </p>
        
        <!-- Call to action buttons -->
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="login" style="background: #4f46e5; color: white; padding: 12px 32px; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background-color 0.2s;">
                <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                Login
            </a>
            <a href="signup" style="background: white; color: #4f46e5; border: 2px solid #4f46e5; padding: 12px 32px; border-radius: 8px; text-decoration: none; font-weight: 500; transition: all 0.2s;">
                <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                Sign Up
            </a>
        </div>
    </div>

    <!-- Features section -->
    <div class="features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 48px;">
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px;">
            <i class="fas fa-shield-alt" style="font-size: 2rem; color: #10b981; margin-bottom: 16px;"></i>
            <h3 style="color: #1f2937; margin-bottom: 8px;">Secure</h3>
            <p style="color: #6b7280; font-size: 0.875rem;">Passwords are hashed using bcrypt for maximum security.</p>
        </div>
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px;">
            <i class="fas fa-bolt" style="font-size: 2rem; color: #f59e0b; margin-bottom: 16px;"></i>
            <h3 style="color: #1f2937; margin-bottom: 8px;">Fast</h3>
            <p style="color: #6b7280; font-size: 0.875rem;">Built with PHP and MySQL for optimal performance.</p>
        </div>
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px;">
            <i class="fas fa-code" style="font-size: 2rem; color: #3b82f6; margin-bottom: 16px;"></i>
            <h3 style="color: #1f2937; margin-bottom: 8px;">Learn</h3>
            <p style="color: #6b7280; font-size: 0.875rem;">Well-commented code to help you learn PHP MVC.</p>
        </div>
    </div>

<?php endif; ?>
