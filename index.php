<?php
require_once 'config.php';
initDB();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StealthChat - Secret Ephemeral Messaging</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🕵️ StealthChat</h1>
            <p class="tagline">Send messages that disappear forever</p>
        </header>
        
        <main class="main-content">
            <div class="hero-section">
                <h2>Create a Secret Chat Room</h2>
                <p>Create a room, share the link, and chat securely. All messages automatically disappear after <?php echo MESSAGE_TTL_MINUTES; ?> minutes.</p>
                
                <form action="create_room.php" method="POST" class="room-form">
                    <button type="submit" class="btn btn-primary">
                        🚀 Create New Secret Room
                    </button>
                </form>
                
                <div class="features">
                    <div class="feature">
                        <h3>🔒 Secure</h3>
                        <p>No registration required. Complete anonymity.</p>
                    </div>
                    <div class="feature">
                        <h3>⏰ Ephemeral</h3>
                        <p>Messages auto-delete after <?php echo MESSAGE_TTL_MINUTES; ?> minutes.</p>
                    </div>
                    <div class="feature">
                        <h3>🌐 Simple</h3>
                        <p>Just share the link and start chatting.</p>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> StealthChat. All messages are temporary.</p>
        </footer>
    </div>
</body>
</html>