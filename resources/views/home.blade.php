<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('../css/home.css') }}">
    <!-- arrow down icon -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <title>Trooby</title>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script>
        window.userRole = "{{ auth()->user()->role }}";
    </script>
</head>
<body>
    <div class="container">
        <!-- Chatbot Header -->
        <div class="chatbot-header">
            <div class="header-info">
                <div class="logo-image">
                    <img src="{{ asset('build/assets/telkomsel-logo.png') }}" alt="Telkomsel Logo"">
                </div>
                <div class="logo-text">
                    <h2>Trooby</h2>
                </div>
            </div>
            <div class="header-actions">
                @if(auth()->user()->role === 'admin')
                    <a href="/admin" class="admin-link">Dashboard Admin</a>
                @endif
                <div class="profile-container">
                    <button class="profile-btn" id="profileBtn">
                        <span class="material-symbols-rounded">account_circle</span>
                    </button>
                    <div class="profile-overlay" id="profileOverlay">
                        <div class="profile-info">
                            <p class="user-name">{{ auth()->user()->name }}</p>
                            @if(auth()->user()->role !== 'guest')
                                <p class="user-email">{{ auth()->user()->email }}</p>
                            @endif
                            <p class="user-role">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn-overlay">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chatbot Body -->
        <div class="chatbot-body">
            <div class="message bot-message">
                <img src="{{ asset('build/assets/telkomsel-logo.png') }}" alt="Telkomsel Logo" class="bot-avatar">
                <div class="message-text">
                    Halo, aku Trooby!👋<br>Apa yang bisa saya bantu?
                </div>
            </div>
            <div class="message user-message">
                
            </div>
            <div class="message bot-message thinking">
                
            </div>
        </div>

        <!-- Chatbot Footer -->
            <div class="chatbot-footer">
            <div id="emoji-picker-container" style="display: none; position: absolute; bottom: 85px; right: 22px; z-index: 1000; box-shadow: 0 5px 15px rgba(0,0,0,0.2); border-radius: 8px; overflow: hidden;">
                <emoji-picker></emoji-picker>
            </div>
            <form action="#" class="chat-form">
                <textarea placeholder="Ketik pesan..." class="message-input" required></textarea>
                <div class="chat-controls">
                    <button type="button" id="emoji-btn" class="material-symbols-rounded">sentiment_satisfied</button>
                    <button type="submit" id="send-message" class="material-symbols-rounded">arrow_upward</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@1/index.js"></script>
    <script src="{{ asset('js/chatbot.js') }}"></script>
    <script>
        document.getElementById('profileBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('profileOverlay').classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            const overlay = document.getElementById('profileOverlay');
            const btn = document.getElementById('profileBtn');
            const emojiContainer = document.getElementById('emoji-picker-container');
            const emojiBtn = document.getElementById('emoji-btn');

            if (btn && !btn.contains(e.target) && overlay && !overlay.contains(e.target)) {
                overlay.classList.remove('show');
            }

            if (emojiBtn && !emojiBtn.contains(e.target) && emojiContainer && !emojiContainer.contains(e.target)) {
                emojiContainer.style.display = 'none';
            }
        });

        // Clear chat history on logout
        document.querySelector('.logout-btn-overlay')?.closest('form')?.addEventListener('submit', function() {
            localStorage.removeItem('chat_history');
        });
    </script>

</body>
</html>