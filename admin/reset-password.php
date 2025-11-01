<?php
require_once '../includes/config.php';

// Only allow this in development environment
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    die('Access denied. This script can only run on localhost.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = 'admin@cinefree.com';
    $new_password = 'admin123';
    
    $pdo = $GLOBALS['pdo'];
    
    $sql = "UPDATE admins SET password_hash = ? WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $result = $stmt->execute([$hashed_password, $email]);
    
    if ($result) {
        echo "<div class='alert alert-success'>Password reset successfully!</div>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
        echo "<p><strong>Password:</strong> " . $new_password . "</p>";
        echo "<p><a href='login.php' class='btn btn-primary'>Go to Login</a></p>";
    } else {
        echo "<div class='alert alert-danger'>Failed to reset password.</div>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1>Reset Admin Password</h1>
                </div>
                <div class="card-body">
                    <p class="text-warning">This will reset the admin password to "admin123"</p>
                    <form method="POST">
                        <button type="submit" class="btn btn-warning">Reset Password</button>
                        <a href="login.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>