<?php
/**
 * Migration: Add admin_credentials table
 * Run this ONCE if you installed before password storage was moved to database.
 * Access: http://localhost/TALENT-main/backend/migrate_admin_credentials.php
 */
require_once 'config.php';

$message = '';
$error = '';

try {
    $conn = getDBConnection();
    if (!$conn) {
        throw new Exception('Database connection failed. Check config.php');
    }
    
    // Create admin_credentials table if it doesn't exist
    $conn->exec("
        CREATE TABLE IF NOT EXISTS admin_credentials (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Check if we need to seed
    $stmt = $conn->query("SELECT COUNT(*) FROM admin_credentials");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin_credentials (username, password_hash) VALUES ('admin', ?)");
        $stmt->execute([$hash]);
        $message = 'Migration complete! Admin credentials table created. Default login: admin / admin123. Change your password in the dashboard.';
    } else {
        $message = 'Migration complete! Admin credentials table already exists with data.';
    }
    
} catch (Exception $e) {
    $error = 'Migration failed: ' . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration - Admin Credentials</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 500px; width: 100%; text-align: center; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-database"></i> Admin Credentials Migration</h1>
        <?php if ($message): ?>
            <div class="success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        <a href="admin/login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Go to Admin Login</a>
        <p style="margin-top: 20px; color: #666; font-size: 14px;">Delete this file (migrate_admin_credentials.php) after running.</p>
    </div>
</body>
</html>
