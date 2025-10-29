<?php
require_once 'config.php';

echo "<h1>StealthChat Setup Test</h1>";

try {
    // Test database
    $pdo = getDB();
    echo "✅ Database connected successfully<br>";
    
    // Test tables
    initDB();
    echo "✅ Tables created/verified<br>";
    
    // Test URL
    echo "✅ Site URL: " . SITE_URL . "<br>";
    
    // Test room creation
    $hash = bin2hex(random_bytes(16));
    $stmt = $pdo->prepare("INSERT INTO rooms (unique_hash, expires_at) VALUES (?, NOW() + INTERVAL 1 HOUR)");
    $stmt->execute([$hash]);
    echo "✅ Test room created: <a href='room.php?room=$hash'>Test Room</a><br>";
    
    // Clean up
    $pdo->prepare("DELETE FROM rooms WHERE unique_hash = ?")->execute([$hash]);
    
    echo "<h2>All Tests Passed! 🎉</h2>";
    echo "<a href='index.php'>Go to StealthChat</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>