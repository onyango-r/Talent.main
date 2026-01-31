<?php
/**
 * Database Connection Test Script
 * Use this to verify your database configuration
 */
require_once 'config.php';

header('Content-Type: application/json');

try {
    $conn = getDBConnection();
    
    if ($conn) {
        // Test query
        $stmt = $conn->query("SELECT COUNT(*) as count FROM contact_messages");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'message' => 'Database connection successful!',
            'data' => [
                'total_messages' => $result['count'],
                'database' => DB_NAME,
                'host' => DB_HOST
            ]
        ]);
    } else {
        throw new Exception('Connection failed');
    }
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed',
        'error' => $e->getMessage()
    ]);
}
?>
