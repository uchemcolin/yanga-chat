<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>YangaChat - Rooms</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Custom styles for chat */
        .chat-layout {
            display: flex;
            height: calc(100vh - 64px);
            background: #f3f4f6;
        }
        
        /* Rooms sidebar */
        .rooms-sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }
        
        .rooms-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .rooms-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .rooms-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }
        
        .room-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        
        .room-item:hover {
            background: #f3f4f6;
        }
        
        .room-item.active {
            background: #e8f0fe;
            border-color: #1a73e8;
        }
        
        .room-icon {
            font-size: 24px;
            margin-right: 12px;
            width: 40px;
            height: 40px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .room-info {
            flex: 1;
        }
        
        .room-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 3px;
        }
        
        .room-preview {
            font-size: 12px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Main chat area */
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
        }
        
        .chat-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            background: white;
        }
        
        .chat-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .chat-header p {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 5px;
        }
        
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f9fafb;
        }
        
        .message {
            display: flex;
            margin-bottom: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        .message-own {
            justify-content: flex-end;
        }
        
        .message-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .message-own .message-bubble {
            background: #1a73e8;
            color: white;
        }
        
        .message-sender {
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: #1a73e8;
        }
        
        .message-own .message-sender {
            color: rgba(255,255,255,0.9);
        }
        
        .message-time {
            font-size: 0.625rem;
            margin-top: 4px;
            color: #9ca3af;
            text-align: right;
        }
        
        .message-own .message-time {
            color: rgba(255,255,255,0.7);
        }
        
        .chat-input-area {
            padding: 20px;
            background: white;
            border-top: 1px solid #e5e7eb;
        }
        
        .chat-input-form {
            display: flex;
            gap: 10px;
        }
        
        .chat-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 25px;
            outline: none;
            transition: border-color 0.2s;
            font-size: 0.95rem;
        }
        
        .chat-input:focus {
            border-color: #1a73e8;
        }
        
        .send-button {
            padding: 12px 24px;
            background: #1a73e8;
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .send-button:hover {
            background: #1557b0;
            transform: scale(1.05);
        }
        
        .send-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }
        
        .typing-indicator {
            padding: 10px 20px;
            color: #6b7280;
            font-style: italic;
            font-size: 0.875rem;
            min-height: 40px;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading spinner */
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #1a73e8;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <style>
        .online-count-badge {
            background: #e8f0fe;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .online-dot-large {
            width: 10px;
            height: 10px;
            background: #4caf50;
            border-radius: 50%;
            display: inline-block;
        }

        .online-users-list {
            margin-top: 10px;
            padding: 10px;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .online-user {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            background: white;
            border-radius: 20px;
            font-size: 0.875rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .online-dot {
            width: 8px;
            height: 8px;
            background: #4caf50;
            border-radius: 50%;
            display: inline-block;
        }

        .typing-user {
            display: inline-block;
            margin-right: 15px;
            color: #666;
            font-style: italic;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { opacity: 0.6; }
            50% { opacity: 1; }
            100% { opacity: 0.6; }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')
        
        <div class="chat-layout">
            <!-- Rooms Sidebar -->
            <div class="rooms-sidebar">
                <div class="rooms-header">
                    <h2>Chat Rooms</h2>
                </div>
                
                <div class="rooms-list" id="rooms-list">
                    @foreach($rooms as $room)
                        <div class="room-item {{ $room->id == $currentRoom->id ? 'active' : '' }}"
                             onclick="switchRoom({{ $room->id }})"
                             data-room-id="{{ $room->id }}">
                            <div class="room-icon">{{ $room->icon }}</div>
                            <div class="room-info">
                                <div class="room-name">{{ $room->name }}</div>
                                <div class="room-preview">
                                    @if($room->latestMessage)
                                        {{ $room->latestMessage->user->name }}: {{ Str::limit($room->latestMessage->message, 30) }}
                                    @else
                                        No messages yet
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Main Chat Area -->
            <div class="chat-main">
                <!-- Chat Header -->
                <!-- Chat Header - UPDATE THIS -->
                <div class="chat-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 id="current-room-name">{{ $currentRoom->name }}</h3>
                            <p id="current-room-description">{{ $currentRoom->description }}</p>
                        </div>
                        <div class="online-count-badge">
                            <span class="online-dot-large"></span>
                            <span id="online-count">0</span> online
                        </div>
                    </div>
                    
                    <!-- Online users list (collapsible) -->
                    <div class="online-users-list" id="online-users">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
                
                <!-- Messages -->
                <div class="messages-container" id="messages-container">
                    @foreach($messages as $message)
                        <div class="message {{ $message->user_id == auth()->id() ? 'message-own' : '' }}">
                            <div class="message-bubble">
                                @if($message->user_id != auth()->id())
                                    <div class="message-sender">{{ $message->user->name }}</div>
                                @endif
                                <div>{{ $message->message }}</div>
                                <div class="message-time">{{ $message->created_at->format('g:i A') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Typing Indicator -->
                <div class="typing-indicator" id="typing-indicator"></div>
                
                <!-- Chat Input -->
                <div class="chat-input-area">
                    <div class="chat-input-form">
                        <input type="text" 
                               class="chat-input" 
                               id="message-input" 
                               placeholder="Type your message..."
                               autocomplete="off">
                        <button class="send-button" id="send-button" onclick="sendMessage()">
                            Send 🚀
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.0/dist/echo.iife.js"></script>

    <script>
        // ===========================================
        // INITIAL SETUP
        // ===========================================
        
        const currentUser = {
            id: {{ auth()->id() }},
            name: "{{ auth()->user()->name }}"
        };
        
        let currentRoom = {
            id: {{ $currentRoom->id }},
            name: "{{ $currentRoom->name }}"
        };
        
        console.log('👤 Logged in as:', currentUser.name);
        console.log('🏠 Current room:', currentRoom.name);

        // ===========================================
        // SETUP ECHO (Real-time listener)
        // ===========================================
        
        window.Pusher = Pusher;
        

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true,
            auth: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        });

        // Listen for messages in the current room
        listenToRoom(currentRoom.id);

        // ===========================================
        // LISTEN TO ROOM - SIMPLIFIED VERSION
        // ===========================================

        function listenToRoom(roomId) {
            // Leave all previous channels
            if (window.messageChannel) {
                window.messageChannel.unsubscribe();
                window.messageChannel = null;
            }
            
            console.log('🔌 Setting up channel for room:', roomId);
            
            // Join PUBLIC channel for messages ONLY
            window.messageChannel = Echo.channel('room.' + roomId);
            
            // Set up message listener
            window.messageChannel.listen('.message.sent', (data) => {
                console.log('📨📨📨 MESSAGE RECEIVED! 📨📨📨', data);
                
                if (data.user.id !== currentUser.id) {
                    addMessageToChat(data);
                }
                updateRoomPreview(roomId, data);
            });
            
            console.log('👂 Now listening for messages in room:', roomId);
        }

        // ===========================================
        // SIMPLE ONLINE USERS TRACKING
        // ===========================================

        let onlineUsers = [];
        let heartbeatInterval;

        // Initialize online tracking
        function initOnlineTracking() {
            // Clear any existing interval
            if (heartbeatInterval) {
                clearInterval(heartbeatInterval);
            }
            
            // Send heartbeat immediately
            sendHeartbeat();
            
            // Send heartbeat every 30 seconds
            heartbeatInterval = setInterval(sendHeartbeat, 30000);
        }

        function sendHeartbeat() {
            fetch('/online-heartbeat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify({
                    room_id: currentRoom.id,
                    user_id: currentUser.id,
                    user_name: currentUser.name
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log('💓 Heartbeat sent', data);
                if (data.users) {
                    onlineUsers = data.users;
                    displayOnlineUsers();
                }
            })
            .catch(error => console.error('Heartbeat error:', error));
        }

        function displayOnlineUsers() {
            const onlineContainer = $('#online-users');
            onlineContainer.empty();
            
            if (onlineUsers.length === 0) {
                onlineContainer.html('<div class="online-user">No one else online</div>');
                $('#online-count').text('0');
                return;
            }
            
            onlineUsers.forEach(user => {
                const isYou = user.id === currentUser.id;
                const userHtml = `
                    <div class="online-user" id="user-${user.id}">
                        <span class="online-dot"></span>
                        <span>${user.name} ${isYou ? '(you)' : ''}</span>
                    </div>
                `;
                onlineContainer.append(userHtml);
            });
            
            $('#online-count').text(onlineUsers.length);
        }

        // Initialize online tracking when room loads
        initOnlineTracking();

        // Update online tracking when switching rooms
        const originalSwitchRoom = switchRoom;
        switchRoom = function(roomId) {
            originalSwitchRoom(roomId);
            initOnlineTracking();
        };

        // ===========================================
        // SEND MESSAGE
        // ===========================================
        
        function sendMessage() {
            const messageInput = $('#message-input');
            const message = messageInput.val().trim();
            
            if (!message) return;
            
            // Disable button
            $('#send-button').prop('disabled', true).text('Sending...');
            
            // Create temporary message for UI
            const tempMessage = {
                id: 'temp-' + Date.now(),
                message: message,
                time_formatted: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                user: {
                    id: currentUser.id,
                    name: currentUser.name
                },
                room_id: currentRoom.id
            };
            
            // Add to chat immediately (optimistic UI)
            addMessageToChat(tempMessage, true);
            
            // Clear input
            messageInput.val('');
            
            // Send to server
            $.ajax({
                url: '/send-message',
                method: 'POST',
                data: {
                    room_id: currentRoom.id,
                    message: message,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('✅ Message sent:', response);
                    
                    // Remove temporary message and add real one
                    $(`#message-${tempMessage.id}`).remove();
                    addMessageToChat(response.message, true);
                    
                    // Update room preview
                    updateRoomPreview(currentRoom.id, response.message);
                },
                error: function(error) {
                    console.error('❌ Error sending message:', error);
                    alert('Failed to send message. Please try again.');
                    
                    // Remove temporary message
                    $(`#message-${tempMessage.id}`).remove();
                },
                complete: function() {
                    $('#send-button').prop('disabled', false).text('Send 🚀');
                    messageInput.focus();
                }
            });
        }

        // ===========================================
        // ADD MESSAGE TO CHAT
        // ===========================================
        
        function addMessageToChat(messageData, isOwn = false) {
            const messagesContainer = $('#messages-container');
            const isOwnMessage = messageData.user.id === currentUser.id || isOwn;
            
            const messageHtml = `
                <div class="message ${isOwnMessage ? 'message-own' : ''}" id="message-${messageData.id}">
                    <div class="message-bubble">
                        ${!isOwnMessage ? `<div class="message-sender">${escapeHtml(messageData.user.name)}</div>` : ''}
                        <div>${escapeHtml(messageData.message)}</div>
                        <div class="message-time">${messageData.time_formatted || messageData.time_ago || 'just now'}</div>
                    </div>
                </div>
            `;
            
            messagesContainer.append(messageHtml);
            
            // Scroll to bottom
            messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
        }

        // ===========================================
        // SWITCH ROOM
        // ===========================================

        function switchRoom(roomId) {
            console.log('🔄 Switching to room:', roomId);
            
            // Show loading
            $('#messages-container').html('<div class="loader"></div>');
            
            // Update active room in sidebar
            $('.room-item').removeClass('active');
            $(`.room-item[data-room-id="${roomId}"]`).addClass('active');
            
            // Get room messages - USING $.ajax INSTEAD OF $.get
            $.ajax({
                url: `/rooms/${roomId}/messages`,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(data) {
                    console.log('📚 Loaded messages for room:', data.room.name);

                    console.log('📚 FULL RESPONSE:', data);  // ← ADD THIS
                    console.log('📚 Loaded messages for room:', data.room.name);
                    console.log('📚 Messages type:', typeof data.messages);
                    console.log('📚 Is Array?', Array.isArray(data.messages));
                    
                    // Update current room
                    currentRoom = {
                        id: data.room.id,
                        name: data.room.name
                    };
                    
                    // Update header
                    $('#current-room-name').text(data.room.name);
                    $('#current-room-description').text(data.room.description);
                    
                    // Clear messages
                    $('#messages-container').empty();
                    
                    /*// Add messages
                    if (data.messages.length === 0) {
                        $('#messages-container').html(`
                            <div style="text-align: center; color: #666; padding: 40px;">
                                👋 No messages yet. Start the conversation!
                            </div>
                        `);
                    } else {
                        data.messages.forEach(message => {
                            addMessageToChat(message, message.user.id === currentUser.id);
                        });
                    }*/

                    // Add messages
                    if (!data.messages || data.messages.length === 0) {
                        $('#messages-container').html(`
                            <div style="text-align: center; color: #666; padding: 40px;">
                                👋 No messages yet. Start the conversation!
                            </div>
                        `);
                    } else {
                        // Handle both array and object
                        let messagesArray = Array.isArray(data.messages) ? data.messages : Object.values(data.messages);
                        
                        messagesArray.forEach(message => {
                            addMessageToChat(message, message.user.id === currentUser.id);
                        });
                    }
                    
                    // Listen to new room
                    listenToRoom(roomId);
                    
                    // Focus input
                    $('#message-input').focus();
                },
                error: function(xhr, status, error) {
                    console.error('❌ Error loading room:', {
                        status: xhr.status,
                        statusText: xhr.statusText,
                        responseText: xhr.responseText
                    });
                    
                    let errorMessage = 'Error loading messages.';
                    if (xhr.status === 401) {
                        errorMessage = 'Authentication error. Please refresh the page.';
                    } else if (xhr.status === 403) {
                        errorMessage = 'You don\'t have permission to view this room.';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Room not found.';
                    }
                    
                    $('#messages-container').html(`
                        <div style="text-align: center; color: #dc2626; padding: 40px;">
                            ❌ ${errorMessage}
                        </div>
                    `);
                }
            });
        }

        // ===========================================
        // UPDATE ROOM PREVIEW
        // ===========================================
        
        function updateRoomPreview(roomId, messageData) {
            const roomItem = $(`.room-item[data-room-id="${roomId}"]`);
            const preview = roomItem.find('.room-preview');
            
            if (preview.length) {
                let senderName = messageData.user.name;
                if (messageData.user.id === currentUser.id) {
                    senderName = 'You';
                }
                
                const messagePreview = messageData.message.length > 30 
                    ? messageData.message.substring(0, 30) + '...' 
                    : messageData.message;
                
                preview.text(`${senderName}: ${messagePreview}`);
            }
        }

        // ===========================================
        // HELPER FUNCTIONS
        // ===========================================
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // 👇 ADD THE SHOWTOAST FUNCTION RIGHT HERE!
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.innerHTML = `
                <div class="toast-content">
                    <div class="toast-emoji">📢</div>
                    <div class="toast-text">
                        <div class="toast-message">${message}</div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 3000);
        }

        // Enter key to send
        $('#message-input').keypress(function(e) {
            if (e.which == 13 && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        console.log('✅ YangaChat with Rooms is ready!');

        function displayOnlineUsers() {
            const onlineContainer = $('#online-users');
            onlineContainer.empty();
            
            if (onlineUsers.length === 0) {
                onlineContainer.html('<div class="online-user">No one else online</div>');
                return;
            }
            
            // Show each online user
            onlineUsers.forEach(user => {
                const isYou = user.id === currentUser.id;
                const userHtml = `
                    <div class="online-user" id="user-${user.id}">
                        <span class="online-dot"></span>
                        <span>${user.name} ${isYou ? '(you)' : ''}</span>
                    </div>
                `;
                onlineContainer.append(userHtml);
            });
            
            // Update count in header
            $('#online-count').text(onlineUsers.length);
        }

        // ===========================================
        // TYPING INDICATORS
        // ===========================================

        let typingTimer;
        let isTyping = false;

        // Call this when user starts typing
        function onUserTyping() {
            // CHECK IF CHANNEL EXISTS FIRST!
            if (!window.currentChannel) {
                console.log('⏳ Channel not ready yet, ignoring typing');
                return;
            }

            if (!isTyping) {
                isTyping = true;
                
                // Broadcast to others that you're typing
                window.currentChannel.whisper('typing', {
                    id: currentUser.id,
                    name: currentUser.name
                });
            }
            
            // Reset timer
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                onUserStoppedTyping();
            }, 2000); // 2 seconds after last keystroke
        }

        function onUserStoppedTyping() {
            if (isTyping) {
                isTyping = false;
                
                // Broadcast that you stopped typing
                window.currentChannel.whisper('stopped-typing', {
                    id: currentUser.id,
                    name: currentUser.name
                });
            }
        }

        function showTypingIndicator(user) {
            // Don't show if it's yourself
            if (user.id === currentUser.id) return;
            
            // Check if indicator already exists for this user
            if ($(`#typing-${user.id}`).length > 0) return;
            
            const indicatorHtml = `
                <div class="typing-user" id="typing-${user.id}">
                    ✏️ ${user.name} is typing...
                </div>
            `;
            
            $('#typing-indicator').append(indicatorHtml);
        }

        function hideTypingIndicator(user) {
            $(`#typing-${user.id}`).remove();
        }

        // Update your message input to detect typing
        $('#message-input').on('input', function() {
            onUserTyping();
        });
    </script>
</body>
</html>