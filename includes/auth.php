<?php
// Admin Authentication Functions

// Check if user is logged in as admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Check if user is logged in (for frontend)
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin (for frontend)
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Require admin authentication
function requireAdminAuth() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Check if user is super admin
function isSuperAdmin() {
    return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'super_admin';
}

// Admin login
function adminLogin($email, $password) {
    $pdo = $GLOBALS['pdo'];
    
    $sql = "SELECT * FROM admins WHERE email = ? AND is_active = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role'];
        
        // Update last login
        $updateSql = "UPDATE admins SET last_login = NOW() WHERE id = ?";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([$admin['id']]);
        
        return true;
    }
    
    return false;
}

// Admin logout
function adminLogout() {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Create default admin user
function createDefaultAdmin() {
    global $pdo;
    
    try {
        // Check if admin user exists in admins table
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = 'admin@cinefree.com'");
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            // Create default admin user in admins table
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password_hash, role, is_active) VALUES (?, ?, ?, 'super_admin', 1)");
            $stmt->execute(['Super Administrator', 'admin@cinefree.com', $hashedPassword]);
            
            error_log("Default admin user created in admins table: admin@cinefree.com / admin123");
        }
    } catch (PDOException $e) {
        error_log("Error creating default admin: " . $e->getMessage());
    }
}
?>