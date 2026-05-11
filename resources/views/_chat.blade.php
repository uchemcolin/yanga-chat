<!DOCTYPE html>
<html>
<head>
    <title>YangaChat - Nigerian Chat Room 🇳🇬</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .chat-header {
            background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            background: #f5f7fb;
        }
        .message {
            margin-bottom: 15px;
            display: flex;
            animation: slideIn 0.3s ease;
        }
        .message-own {
            justify-content: flex-end;
        }
        .message-bubble {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .message-own .message-bubble {
            background: #1a73e8;
            color: white;
        }
        .message-sender {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 3px;
            color: #666;
        }
        .message-own .message-sender {
            color: rgba(255,255,255,0.8);
        }
        .message-time {
            font-size: 10px;
            margin-top: 3px;
            color: #999;
            text-align: right;
        }
        .chat-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        .chat-input input {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            outline: none;
            transition: border 0.3s;
        }
        .chat-input input:focus {
            border-color: #1a73e8;
        }
        .chat-input button {
            padding: 12px 25px;
            background: #1a73e8;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .chat-input button:hover {
            transform: scale(1.05);
        }
        .online-users {
            background: white;
            padding: 10px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .online-user {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }
        .online-dot {
            width: 10px;
            height: 10px;
            background: #4caf50;
            border-radius: 50%;
            display: inline-block;
        }
        .typing-indicator {
            padding: 10px 20px;
            color: #666;
            font-style: italic;
            font-size: 14px;
            min-height: 40px;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-4">
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
            <h1 class="text-2xl font-bold">🇳🇬 YangaChat</h1>
            <p class="text-sm opacity-90">Logged in as: <strong>{{ Auth::user()->name }}</strong></p>
        </div>

        <!-- Online Users (will populate later) -->
        <div class="online-users" id="online-users">
            <div class="online-user">
                <span class="online-dot"></span>
                <span>{{ Auth::user()->name }} (you)</span>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="chat-messages" id="chat-messages">
            <!-- Messages will appear here -->
            <div style="text-align: center; color: #666; padding: 20px;">
                👋 Welcome to YangaChat! Start chatting!
            </div>
        </div>

        <!-- Typing Indicator -->
        <div class="typing-indicator" id="typing-indicator"></div>

        <!-- Chat Input -->
        <div class="chat-input">
            <input type="text" id="message-input" placeholder="Type your message..." />
            <button onclick="sendMessage()">Send 🚀</button>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.0/dist/echo.iife.js"></script>

    <script>
        // Get current user
        const currentUser = {
            id: {{ Auth::id() }},
            name: "{{ Auth::user()->name }}"
        };
        
        console.log("👤 Logged in as:", currentUser.name);

        // Setup Echo
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true,
            authEndpoint: '/broadcasting/auth'  // For private channels later
        });

        console.log("📻 Echo connected!");

        // Join chat channel (public for now, will be private later)
        const channel = Echo.channel('chat');

        // Listen for new messages
        channel.listen('.message.sent', (data) => {
            console.log("📨 New message:", data);
            addMessageToChat(data.user.name, data.message, data.user.id === currentUser.id);
        });

        // Function to send message
        function sendMessage() {
            const message = $('#message-input').val().trim();
            
            if (!message) return;
            
            console.log("Sending message:", message);
            
            $.post('/send-message', {
                message: message,
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .done(() => {
                $('#message-input').val('');
            })
            .fail((error) => {
                console.error("Failed to send:", error);
                alert("Message failed to send!");
            });
        }

        // Function to add message to chat
        function addMessageToChat(username, message, isOwn = false) {
            const messagesDiv = $('#chat-messages');
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            
            // Remove welcome message if it's the first message
            if (messagesDiv.children().length === 1 && messagesDiv.text().includes("Welcome")) {
                messagesDiv.empty();
            }
            
            const messageHtml = `
                <div class="message ${isOwn ? 'message-own' : ''}">
                    <div class="message-bubble">
                        <div class="message-sender">${isOwn ? 'You' : username}</div>
                        <div>${escapeHtml(message)}</div>
                        <div class="message-time">${time}</div>
                    </div>
                </div>
            `;
            
            messagesDiv.append(messageHtml);
            
            // Scroll to bottom
            messagesDiv.scrollTop(messagesDiv[0].scrollHeight);
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Enter key to send
        $('#message-input').keypress(function(e) {
            if (e.which == 13) {
                sendMessage();
            }
        });
    </script>
</body>
</html>