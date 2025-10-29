<?php
require_once 'config.php';
initDB();

function generateRoomHash() {
    return bin2hex(random_bytes(32));
}

try {
    $pdo = getDB();
    $hash = generateRoomHash();
    
    // Use MySQL's NOW() function directly for consistency
    $stmt = $pdo->prepare("INSERT INTO rooms (unique_hash, expires_at) VALUES (?, NOW() + INTERVAL ? HOUR)");
    $stmt->execute([$hash, ROOM_TTL_HOURS]);
    
    // Redirect to room page in the same subfolder
    header("Location: room.php?room=" . $hash);
    exit;
    
} catch (Exception $e) {
    error_log("Room creation error: " . $e->getMessage());
    http_response_code(500);
    echo "Error creating room. Please try again.";
    echo "<br><a href='index.php'>Go back to homepage</a>";
}
?>