<?php
require_once '../config.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Get the most recent active CV
    $stmt = $conn->prepare("SELECT * FROM cv_files WHERE is_active = 1 ORDER BY uploaded_at DESC LIMIT 1");
    $stmt->execute();
    $cv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cv) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'CV not found']);
        exit();
    }
    
    $filePath = $cv['file_path'];
    
    if (!file_exists($filePath)) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'CV file not found on server']);
        exit();
    }
    
    // Set headers for file download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $cv['original_filename'] . '"');
    header('Content-Length: ' . filesize($filePath));
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: public');
    
    // Clear output buffer
    ob_clean();
    flush();
    
    // Read and output file
    readfile($filePath);
    exit();
    
} catch(Exception $e) {
    error_log("CV download error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred while downloading the CV']);
}
?>
