<?php
/**
 * Layout Template
 * 
 * This is the main layout file that wraps all pages.
 * It includes the sidebar, header, and content area.
 */

// Start session to check if user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get user data if logged in
$loggedIn = $_SESSION['logged_in'] ?? false;
$userName = $_SESSION['user_name'] ?? 'Guest';
$userInitial = $loggedIn ? strtoupper(substr($userName, 0, 1)) : 'G';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Home'; ?> - My App</title>
    <!-- Main layout CSS -->
    <link rel="stylesheet" href="public/css/layout.css">
    <!-- Inter font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php 
// Check if this is an auth page (no sidebar)
// Auth pages are login and signup - they have their own styling
$isAuthPage = isset($pageTitle) && in_array($pageTitle, ['Login', 'Sign Up']);
?>

<?php if (!$isAuthPage): ?>
<!-- ==================== SIDEBAR (only for non-auth pages) ==================== -->
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-rocket" style="margin-right: 8px;"></i> My App
    </div>
    <ul class="sidebar-menu">
        <!-- Home link - always visible -->
        <li>
            <a href="home" class="<?php echo $pageTitle === 'Home' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
        </li>
        
        <?php if ($loggedIn): ?>
            <!-- Links for logged-in users -->
            <li>
                <a href="#">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <li>
                <a href="logout" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        <?php else: ?>
            <!-- Links for guests (not logged in) -->
            <li>
                <a href="login" class="<?php echo $pageTitle === 'Login' ? 'active' : ''; ?>">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </li>
            <li>
                <a href="signup" class="<?php echo $pageTitle === 'Sign Up' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i> Sign Up
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>

<!-- ==================== MAIN CONTENT WRAPPER ==================== -->
<div class="main-wrapper">
    
    <!-- Top Header -->
    <header class="top-header">
        <button class="toggle-btn" onclick="toggleSidebar()" title="Toggle Sidebar">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- User Profile Display -->
        <div class="user-profile">
            <div class="avatar" style="background: <?php echo $loggedIn ? '#4f46e5' : '#9ca3af'; ?>;">
                <?php echo htmlspecialchars($userInitial); ?>
            </div>
            <span><?php echo htmlspecialchars($userName); ?></span>
            <?php if ($loggedIn): ?>
                <span style="color: #10b981; font-size: 0.75rem; margin-left: 8px;">
                    <i class="fas fa-circle" style="font-size: 8px;"></i> Online
                </span>
            <?php endif; ?>
        </div>
    </header>

    <!-- Content Area -->
    <main class="content-area">
        <?php if (isset($view) && file_exists($view)): ?>
            <?php require $view; ?>
        <?php else: ?>
            <p>Content not found.</p>
        <?php endif; ?>
    </main>
</div>

<?php else: ?>
<!-- ==================== AUTH PAGES (no sidebar) ==================== -->
<!-- Login and Signup pages render directly without the sidebar layout -->
<?php if (isset($view) && file_exists($view)): ?>
    <?php require $view; ?>
<?php else: ?>
    <p>Content not found.</p>
<?php endif; ?>

<?php endif; ?>

<script>
/**
 * Toggle Sidebar Visibility
 * This function shows/hides the sidebar on mobile or when user clicks the toggle button
 */
function toggleSidebar() {
    document.body.classList.toggle('sidebar-closed');
}
</script>

</body>
</html>
