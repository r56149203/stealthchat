<?php
require_once 'config.php';

header('Content-Type: application/json');

$roomHash = $_GET['room'] ?? '';

if (empty($roomHash)) {
    echo json_encode(['success' => false, 'error' => 'Room hash required']);
    exit;
}

try {
    $pdo = getDB();
    
    // Get room ID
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
    
    // Get messages for this room
    $currentTime = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        SELECT m.id, m.message_text, m.created_at, m.expires_at 
        FROM messages m 
        WHERE m.room_id = ? 
        AND (m.expires_at > ? OR m.expires_at IS NULL)
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([$room['id'], $currentTime]);
    $messages = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'messages' => $messages
    ]);
    
} catch (Exception $e) {
    error_log("Get messages error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Internal server error']);
}
?>