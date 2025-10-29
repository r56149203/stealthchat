<?php
require_once 'config.php';

function cleanupExpiredData($pdo) {
    $currentTime = date('Y-m-d H:i:s');
    $results = [];
    
    // Delete expired messages
    $stmt = $pdo->prepare("DELETE FROM messages WHERE expires_at < ?");
    $stmt->execute([$currentTime]);
    $results['messages_deleted'] = $stmt->rowCount();
    
    // Delete expired rooms and their messages (via CASCADE)
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE expires_at < ?");
    $stmt->execute([$currentTime]);
    $results['rooms_deleted'] = $stmt->rowCount();
    
    return $results;
}

try {
    $pdo = getDB();
    $results = cleanupExpiredData($pdo);
    
    if (php_sapi_name() === 'cli') {
        echo "Cleanup completed: " . $results['messages_deleted'] . " messages and " . $results['rooms_deleted'] . " rooms deleted\n";
    } else {
        echo json_encode(['success' => true, 'results' => $results]);
    }
    
} catch (Exception $e) {
    error_log("Cleanup error: " . $e->getMessage());
    
    if (php_sapi_name() === 'cli') {
        echo "Error: " . $e->getMessage() . "\n";
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Cleanup failed']);
    }
}
?>