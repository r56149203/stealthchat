<?php
require_once 'config.php';
initDB();

$roomHash = $_GET['room'] ?? '';

if (empty($roomHash)) {
    header("Location: index.php");
    exit;
}

// Validate room exists
$pdo = getDB();
$stmt = $pdo->prepare("
    SELECT id, unique_hash, created_at 
    FROM rooms 
    WHERE unique_hash = ? 
    AND expires_at > NOW()
    AND is_active = 1
");
$stmt->execute([$roomHash]);
$room = $stmt->fetch();

if (!$room) {
    header("Location: index.php");
    exit;
}

$roomUrl = SITE_URL . '/room.php?room=' . $roomHash;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Room - StealthChat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="room-header">
            <h1>🔒 Secret Chat Room</h1>
            <div class="room-info">
                <p>Share this link: <code id="roomUrl"><?php echo $roomUrl; ?></code></p>
                <button id="copyButton" class="btn btn-secondary">Copy Link</button>
                <a href="index.php" class="btn btn-outline">Create New Room</a>
            </div>
        </header>

        <main class="chat-container">
            <div class="messages-container" id="messagesContainer">
                <div class="loading">Loading messages...</div>
            </div>

            <div class="message-form-container">
                <form id="messageForm" class="message-form">
                    <input type="hidden" name="room_hash" id="roomHashInput" value="<?php echo htmlspecialchars($roomHash); ?>">
                    <div class="input-group">
                        <input type="text" name="message" id="messageInput" 
                               placeholder="Type your secret message (disappears in <?php echo MESSAGE_TTL_MINUTES; ?> minutes)..."
                               maxlength="500" required>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </form>
                <p class="message-info">💡 Messages automatically disappear after <?php echo MESSAGE_TTL_MINUTES; ?> minutes</p>
            </div>
        </main>
    </div>

    <script src="js/script.js"></script>
    <script>
        // Modern copy function with fallback
        document.getElementById('copyButton').addEventListener('click', function() {
            const roomUrl = document.getElementById('roomUrl');
            const url = roomUrl.textContent;
            
            // Try modern clipboard API first
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    showCopyMessage('Room link copied to clipboard!');
                }).catch(function() {
                    fallbackCopyText(url);
                });
            } else {
                fallbackCopyText(url);
            }
        });
        
        function fallbackCopyText(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                const successful = document.execCommand('copy');
                showCopyMessage(successful ? 'Room link copied to clipboard!' : 'Failed to copy link');
            } catch (err) {
                showCopyMessage('Failed to copy link. Please copy manually.');
            }
            
            document.body.removeChild(textArea);
        }
        
        function showCopyMessage(message) {
            // Create a temporary message
            const messageEl = document.createElement('div');
            messageEl.textContent = message;
            messageEl.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #4CAF50;
                color: white;
                padding: 10px 20px;
                border-radius: 5px;
                z-index: 1000;
                box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            `;
            document.body.appendChild(messageEl);
            
            setTimeout(function() {
                document.body.removeChild(messageEl);
            }, 3000);
        }
    </script>
</body>
</html>