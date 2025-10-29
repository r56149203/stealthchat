class StealthChat {
    constructor() {
        this.messagesContainer = document.getElementById('messagesContainer');
        this.messageForm = document.getElementById('messageForm');
        this.messageInput = document.getElementById('messageInput');
        this.roomHash = document.getElementById('roomHashInput')?.value;
        this.init();
    }
    
    init() {
        if (this.messageForm) {
            this.messageForm.addEventListener('submit', (e) => this.handleMessageSubmit(e));
        }
        
        if (this.roomHash && this.messagesContainer) {
            this.loadMessages();
            this.interval = setInterval(() => this.loadMessages(), 3000);
        }
    }
    
    async handleMessageSubmit(e) {
        e.preventDefault();
        
        const message = this.messageInput.value.trim();
        if (!message) return;
        
        const submitBtn = this.messageForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        this.messageInput.disabled = true;
        
        try {
            const formData = new FormData();
            formData.append('room_hash', this.roomHash);
            formData.append('message', message);
            
            const response = await fetch('post_message.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.messageInput.value = '';
                await this.loadMessages();
            } else {
                alert('Error: ' + result.error);
            }
            
        } catch (error) {
            alert('Network error. Please try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            this.messageInput.disabled = false;
            this.messageInput.focus();
        }
    }
    
    async loadMessages() {
        if (!this.roomHash || !this.messagesContainer) return;
        
        try {
            const response = await fetch(`get_messages.php?room=${this.roomHash}`);
            const result = await response.json();
            
            if (result.success) {
                this.displayMessages(result.messages);
            }
        } catch (error) {
            // Silent fail - will retry on next interval
        }
    }
    
    displayMessages(messages) {
        if (!messages || messages.length === 0) {
            this.messagesContainer.innerHTML = `
                <div class="no-messages">
                    No messages yet. Be the first to send a secret message!
                </div>
            `;
            return;
        }
        
        const messagesHTML = messages.map(message => `
            <div class="message" data-message-id="${message.id}">
                <div class="message-content">${this.escapeHtml(message.message_text)}</div>
                <div class="message-time">
                    ${this.formatTime(message.created_at)} • Expires in: ${this.getTimeLeft(message.expires_at)}
                </div>
            </div>
        `).join('');
        
        this.messagesContainer.innerHTML = messagesHTML;
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    formatTime(timestamp) {
        const date = new Date(timestamp);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }
    
    getTimeLeft(expiresAt) {
        const now = new Date();
        const expires = new Date(expiresAt);
        const diffMs = expires - now;
        const diffMins = Math.max(0, Math.floor(diffMs / 60000));
        
        if (diffMins < 1) return '<1 min';
        if (diffMins < 60) return `${diffMins} min`;
        
        const diffHours = Math.floor(diffMins / 60);
        return `${diffHours} hour${diffHours !== 1 ? 's' : ''}`;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    window.stealthChat = new StealthChat();
});