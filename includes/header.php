<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/User.php';

// Check if user is logged in
if (!User::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get user info
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userRole = $_SESSION['user_role'] ?? 'user';
$userProfilePicture = $_SESSION['user_profile_picture'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Product Inventory'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">
                <i class="bi bi-box-seam"></i>
                <span>Product Inventory</span>
            </a>
            <button class="sidebar-close d-lg-none" id="sidebarClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-link <?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="products.php" class="sidebar-link <?php echo ($currentPage ?? '') === 'products' ? 'active' : ''; ?>">
                <i class="bi bi-list-ul"></i>
                <span>Products</span>
            </a>
            <a href="add_product.php" class="sidebar-link <?php echo ($currentPage ?? '') === 'add' ? 'active' : ''; ?>">
                <i class="bi bi-plus-circle"></i>
                <span>Add Product</span>
            </a>
            <a href="profile.php" class="sidebar-link <?php echo ($currentPage ?? '') === 'profile' ? 'active' : ''; ?>">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
            </a>
            
            <div class="sidebar-divider"></div>
            
            <div class="sidebar-section-title">Settings</div>
            <div class="sidebar-link" style="cursor: default; padding: 12px 20px;">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-moon-stars me-2"></i>
                        <span>Dark Mode</span>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="darkModeToggle" style="cursor: pointer; width: 50px; height: 24px;">
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <?php if ($userProfilePicture): ?>
                    <img src="<?php echo htmlspecialchars($userProfilePicture); ?>" 
                         alt="Profile" class="sidebar-user-avatar">
                <?php else: ?>
                    <div class="sidebar-user-avatar-placeholder">
                        <i class="bi bi-person-circle"></i>
                    </div>
                <?php endif; ?>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?php echo htmlspecialchars($userName); ?></div>
                    <div class="sidebar-user-email"><?php echo htmlspecialchars($userEmail); ?></div>
                </div>
            </div>
            <button class="btn btn-sm btn-outline-danger w-100 mt-2" id="logoutBtn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>
    </aside>
    
    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navigation -->
        <nav class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="topbar-title"><?php echo $pageTitle ?? 'Product Inventory'; ?></span>
            </div>
            
            <div class="topbar-right">
                <span class="topbar-user-badge">
                    <?php if ($userRole === 'admin'): ?>
                        <span class="badge bg-danger">Admin</span>
                    <?php endif; ?>
                </span>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="main-content">
