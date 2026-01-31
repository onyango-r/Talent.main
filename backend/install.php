<?php
/**
 * Installation Script for Football Portfolio Backend
 * Run this once to set up the database automatically
 */

// Configuration
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'football_portfolio';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backend Installation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        
        .step {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .step h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .step p {
            color: #666;
            line-height: 1.6;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s;
            width: 100%;
            text-align: center;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-cog"></i> Backend Installation</h1>
        <p class="subtitle">Football Portfolio Database Setup</p>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dbHost = $_POST['db_host'] ?? 'localhost';
            $dbUser = $_POST['db_user'] ?? 'root';
            $dbPass = $_POST['db_pass'] ?? '';
            $dbName = $_POST['db_name'] ?? 'football_portfolio';
            
            try {
                // Connect to MySQL
                $conn = new PDO("mysql:host=$dbHost", $dbUser, $dbPass);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Create database
                $conn->exec("CREATE DATABASE IF NOT EXISTS $dbName");
                $conn->exec("USE $dbName");
                
                // Create tables
                $sql = "
                CREATE TABLE IF NOT EXISTS contact_messages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    message TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    is_read BOOLEAN DEFAULT FALSE
                );
                
                CREATE TABLE IF NOT EXISTS cv_files (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    filename VARCHAR(255) NOT NULL,
                    original_filename VARCHAR(255) NOT NULL,
                    file_path VARCHAR(500) NOT NULL,
                    file_size INT NOT NULL,
                    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    is_active BOOLEAN DEFAULT TRUE
                );
                
                CREATE TABLE IF NOT EXISTS admin_sessions (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    session_token VARCHAR(255) NOT NULL UNIQUE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    expires_at TIMESTAMP NOT NULL
                );
                
                CREATE TABLE IF NOT EXISTS admin_credentials (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(100) NOT NULL UNIQUE,
                    password_hash VARCHAR(255) NOT NULL,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                );
                ";
                
                $conn->exec($sql);
                
                // Seed default admin if table is empty (username: admin, password: admin123)
                $stmt = $conn->query("SELECT COUNT(*) FROM admin_credentials");
                if ($stmt->fetchColumn() == 0) {
                    $hash = password_hash('admin123', PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO admin_credentials (username, password_hash) VALUES ('admin', ?)");
                    $stmt->execute([$hash]);
                }
                
                echo '<div class="success">';
                echo '<i class="fas fa-check-circle"></i> <strong>Installation Successful!</strong><br>';
                echo 'Database and tables have been created successfully.';
                echo '</div>';
                
                echo '<div class="step">';
                echo '<h3><i class="fas fa-info-circle"></i> Next Steps</h3>';
                echo '<p>1. Update <code>backend/config.php</code> with your database credentials (if needed)</p>';
                echo '<p>2. Login with username <code>admin</code> and password <code>admin123</code></p>';
                echo '<p>3. Change your password in the dashboard (Settings section)</p>';
                echo '<p>4. Delete this <code>install.php</code> file for security</p>';
                echo '</div>';
                
                echo '<a href="admin/login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Go to Admin Login</a>';
                
            } catch(PDOException $e) {
                echo '<div class="error">';
                echo '<i class="fas fa-exclamation-circle"></i> <strong>Installation Failed!</strong><br>';
                echo 'Error: ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }
        } else {
        ?>
        
        <form method="POST">
            <div class="step">
                <h3><i class="fas fa-database"></i> Database Configuration</h3>
                <p>Enter your database connection details below:</p>
            </div>
            
            <div class="form-group">
                <label for="db_host">Database Host</label>
                <input type="text" id="db_host" name="db_host" value="localhost" required>
            </div>
            
            <div class="form-group">
                <label for="db_user">Database Username</label>
                <input type="text" id="db_user" name="db_user" value="root" required>
            </div>
            
            <div class="form-group">
                <label for="db_pass">Database Password</label>
                <input type="password" id="db_pass" name="db_pass" placeholder="Leave empty for XAMPP default">
            </div>
            
            <div class="form-group">
                <label for="db_name">Database Name</label>
                <input type="text" id="db_name" name="db_name" value="football_portfolio" required>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-play"></i> Install Database
            </button>
        </form>
        
        <div class="step" style="margin-top: 20px;">
            <h3><i class="fas fa-exclamation-triangle"></i> Important Notes</h3>
            <p>• Make sure MySQL is running before installation</p>
            <p>• Default XAMPP credentials: username=<code>root</code>, password=<code>empty</code></p>
            <p>• This will create a new database called <code>football_portfolio</code></p>
            <p>• Delete this file after successful installation</p>
        </div>
        
        <?php } ?>
    </div>
</body>
</html>
