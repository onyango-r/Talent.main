<?php
require_once '../config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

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
    
    // Get the most recent active CV info
    $stmt = $conn->prepare("SELECT id, original_filename, file_size, uploaded_at FROM cv_files WHERE is_active = 1 ORDER BY uploaded_at DESC LIMIT 1");
    $stmt->execute();
    $cv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cv) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'No CV available']);
        exit();
    }
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => [
            'filename' => $cv['original_filename'],
            'size' => $cv['file_size'],
            'uploaded_at' => $cv['uploaded_at']
        ]
    ]);
    
} catch(Exception $e) {
    error_log("Get CV info error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
?>
