<?php
session_start();
require_once '../config.php';

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle password change
$passwordMessage = '';
$passwordError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $passwordError = 'All fields are required';
    } elseif (strlen($newPassword) < 6) {
        $passwordError = 'New password must be at least 6 characters';
    } elseif ($newPassword !== $confirmPassword) {
        $passwordError = 'New passwords do not match';
    } else {
        $admin = getAdminCredentials();
        if ($admin && password_verify($currentPassword, $admin['password_hash'])) {
            try {
                $conn = getDBConnection();
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admin_credentials SET password_hash = ? WHERE username = ?");
                $stmt->execute([$hash, $_SESSION['admin_username']]);
                $passwordMessage = 'Password changed successfully!';
            } catch (Exception $e) {
                $passwordError = 'Failed to update password. Please try again.';
            }
        } else {
            $passwordError = 'Current password is incorrect';
        }
    }
}

// Handle CV upload
$uploadMessage = '';
$uploadError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cv_file'])) {
    $file = $_FILES['cv_file'];
    
    // Validate file
    if ($file['error'] === UPLOAD_ERR_OK) {
        $fileSize = $file['size'];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Check file size
        if ($fileSize > MAX_FILE_SIZE) {
            $uploadError = 'File size exceeds 5MB limit';
        }
        // Check file extension
        elseif (!in_array($fileExt, ALLOWED_EXTENSIONS)) {
            $uploadError = 'Only PDF, DOC, and DOCX files are allowed';
        }
        else {
            // Generate unique filename
            $newFileName = 'cv_' . time() . '_' . uniqid() . '.' . $fileExt;
            $uploadPath = UPLOAD_DIR . $newFileName;
            
            if (move_uploaded_file($fileTmpName, $uploadPath)) {
                try {
                    $conn = getDBConnection();
                    
                    // Deactivate all previous CVs
                    $stmt = $conn->prepare("UPDATE cv_files SET is_active = 0");
                    $stmt->execute();
                    
                    // Insert new CV
                    $stmt = $conn->prepare("INSERT INTO cv_files (filename, original_filename, file_path, file_size) VALUES (:filename, :original_filename, :file_path, :file_size)");
                    $stmt->bindParam(':filename', $newFileName);
                    $stmt->bindParam(':original_filename', $fileName);
                    $stmt->bindParam(':file_path', $uploadPath);
                    $stmt->bindParam(':file_size', $fileSize);
                    
                    if ($stmt->execute()) {
                        $uploadMessage = 'CV uploaded successfully!';
                    } else {
                        $uploadError = 'Failed to save CV information to database';
                    }
                } catch(Exception $e) {
                    $uploadError = 'Database error: ' . $e->getMessage();
                }
            } else {
                $uploadError = 'Failed to upload file';
            }
        }
    } else {
        $uploadError = 'Upload error: ' . $file['error'];
    }
}

// Get current CV
$currentCV = null;
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM cv_files WHERE is_active = 1 ORDER BY uploaded_at DESC LIMIT 1");
    $stmt->execute();
    $currentCV = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    error_log("Error fetching CV: " . $e->getMessage());
}

// Get contact messages
$messages = [];
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 50");
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    error_log("Error fetching messages: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Football Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .upload-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-input {
            width: 100%;
            padding: 12px;
            border: 2px dashed #ddd;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .password-field {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .password-field input {
            flex: 1;
        }
        
        .toggle-password {
            padding: 10px 14px;
            background: #f0f0f0;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            color: #666;
            transition: all 0.2s;
        }
        
        .toggle-password:hover {
            background: #e0e0e0;
            color: #333;
        }
        
        .current-cv {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        
        .current-cv p {
            margin: 5px 0;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .messages-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .messages-table th,
        .messages-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .messages-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .messages-table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-unread {
            background: #ff6b6b;
            color: white;
        }
        
        .badge-read {
            background: #51cf66;
            color: white;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        
        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-icon.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-info h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <div class="header-actions">
           <!-- <a href="../../index.html" class="btn btn-primary" target="_blank">
                < <i class="fas fa-external-link-alt"></i> View Website
            </a>
-->
            <a href="logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <div class="container">
        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($messages); ?></h3>
                    <p>Total Messages</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $currentCV ? '1' : '0'; ?></h3>
                    <p>Active CV</p>
                </div>
            </div>
        </div>
        
        <!-- Change Password Section -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-key"></i> Change Password
            </div>
            
            <?php if ($passwordMessage): ?>
                <div class="message message-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($passwordMessage); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($passwordError): ?>
                <div class="message message-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($passwordError); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="upload-form">
                <input type="hidden" name="action" value="change_password">
                <div class="form-group">
                    <label for="current_password"><i class="fas fa-lock"></i> Current Password</label>
                    <div class="password-field">
                        <input type="password" id="current_password" name="current_password" required class="file-input">
                        <button type="button" class="toggle-password" onclick="togglePassword('current_password', this)" title="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="new_password"><i class="fas fa-key"></i> New Password</label>
                    <div class="password-field">
                        <input type="password" id="new_password" name="new_password" required minlength="6" class="file-input" placeholder="At least 6 characters">
                        <button type="button" class="toggle-password" onclick="togglePassword('new_password', this)" title="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-key"></i> Confirm New Password</label>
                    <div class="password-field">
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6" class="file-input">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)" title="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Change Password
                </button>
            </form>
        </div>
        
        <!-- CV Upload Section -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-upload"></i> Upload CV
            </div>
            
            <?php if ($uploadMessage): ?>
                <div class="message message-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($uploadMessage); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($uploadError): ?>
                <div class="message message-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($uploadError); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <div class="file-input-wrapper">
                    <input type="file" name="cv_file" accept=".pdf,.doc,.docx" required class="file-input">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-cloud-upload-alt"></i> Upload CV
                </button>
            </form>
            
            <?php if ($currentCV): ?>
                <div class="current-cv">
                    <h4><i class="fas fa-file-alt"></i> Current CV</h4>
                    <p><strong>Filename:</strong> <?php echo htmlspecialchars($currentCV['original_filename']); ?></p>
                    <p><strong>Size:</strong> <?php echo number_format($currentCV['file_size'] / 1024, 2); ?> KB</p>
                    <p><strong>Uploaded:</strong> <?php echo date('F j, Y, g:i a', strtotime($currentCV['uploaded_at'])); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Contact Messages Section -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-comments"></i> Contact Messages
            </div>
            
            <?php if (empty($messages)): ?>
                <p style="text-align: center; color: #666; padding: 20px;">No messages yet.</p>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . (strlen($msg['message']) > 100 ? '...' : ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId, btn) {
            var input = document.getElementById(inputId);
            var icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                btn.title = 'Hide password';
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                btn.title = 'Show password';
            }
        }
    </script>
</body>
</html>
