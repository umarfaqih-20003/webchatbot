document.addEventListener('DOMContentLoaded', () => {
    const chatBody = document.querySelector('.chatbot-body');
    const chatForm = document.querySelector('.chat-form');
    const messageInput = document.querySelector('.message-input');
    const emojiBtn = document.getElementById('emoji-btn');
    const emojiPickerContainer = document.getElementById('emoji-picker-container');
    const emojiPicker = document.querySelector('emoji-picker');

    // Load chat history from localStorage
    if (window.userRole === 'guest') {
        localStorage.removeItem('chat_history');
    }
    loadChatHistory();

    // Toggle emoji picker
    emojiBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        emojiPickerContainer.style.display = emojiPickerContainer.style.display === 'none' ? 'block' : 'none';
    });

    // Handle emoji selection
    emojiPicker.addEventListener('emoji-click', event => {
        const emoji = event.detail.unicode;
        messageInput.value += emoji;
        messageInput.focus();
        // Optionally close picker after selection
        // emojiPickerContainer.style.display = 'none';
    });

    messageInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const message = messageInput.value.trim();
        if (!message) return;

        addUserMessage(message);
        saveToHistory('user', message);
        messageInput.value = '';

        const thinkingEl = addThinking();

        try {
            const res = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message })
            });

            const data = await res.json();
            thinkingEl.remove();
            addBotMessage(data.reply);
            saveToHistory('bot', data.reply);
        } catch (err) {
            thinkingEl.remove();
            addBotMessage('Terjadi kesalahan.');
        }
    });

    function addUserMessage(text) {
        const el = document.createElement('div');
        el.className = 'message user-message';
        el.innerHTML = `
            <div class="message-text">${text}</div>
        `;
        chatBody.appendChild(el);
        scrollBottom();
    }

    function addBotMessage(text) {
        const el = document.createElement('div');
        el.className = 'message bot-message';

        // Render markdown
        const htmlContent = marked.parse(text);

        el.innerHTML = `
            <img class="bot-avatar" src="build/assets/telkomsel-logo.png">
            <div class="message-text">${htmlContent}</div>
        `;
        chatBody.appendChild(el);
        scrollBottom();
    }

    function addThinking() {
        const el = document.createElement('div');
        el.className = 'message bot-message thinking';
        el.innerHTML = `
            <img class="bot-avatar" src="build/assets/telkomsel-logo.png">
            <div class="message-text">
                <div class="thinking-indicator">
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                </div>
            </div>
        `;
        chatBody.appendChild(el);
        scrollBottom();
        return el;
    }

    function scrollBottom() {
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function saveToHistory(role, text) {
        if (window.userRole === 'guest') return;

        const history = JSON.parse(localStorage.getItem('chat_history') || '[]');
        history.push({ role, text });
        localStorage.setItem('chat_history', JSON.stringify(history));
    }

    function loadChatHistory() {
        const history = JSON.parse(localStorage.getItem('chat_history') || '[]');
        if (history.length > 0) {
            // Optional: clear initial static welcome message if history exists
            // For now, we'll just append
            history.forEach(item => {
                if (item.role === 'user') {
                    addUserMessage(item.text);
                } else {
                    addBotMessage(item.text);
                }
            });
        }
    }
});
