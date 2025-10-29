<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$roomHash = $_POST['room_hash'] ?? '';
$message = trim($_POST['message'] ?? '');

if (empty($roomHash) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Room hash and message are required']);
    exit;
}

if (strlen($message) > 500) {
    echo json_encode(['success' => false, 'error' => 'Message too long (max 500 characters)']);
    exit;
}

try {
    $pdo = getDB();
    
    // Verify room exists
    $stmt = $pdo->prepare("
        SELECT id FROM rooms 
        WHERE unique_hash = ? 
        AND (expires_at > NOW() OR expires_at IS NULL)
        AND is_active = 1
    ");
    $stmt->execute([$roomHash]);
    $room = $stmt->fetch();
    
    if (!$room) {
        echo json_encode(['success' => false, 'error' => 'Room not found or expired']);
        exit;
    }
    
    // Insert message with expiration
    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . MESSAGE_TTL_MINUTES . ' minutes'));
    $stmt = $pdo->prepare("INSERT INTO messages (room_id, message_text, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$room['id'], $message, $expiresAt]);
    
    echo json_encode([
        'success' => true, 
        'message_id' => $pdo->lastInsertId()
    ]);
    
} catch (Exception $e) {
    error_log("Message post error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Internal server error']);
}
?>