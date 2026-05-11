<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>YangaChat - Private Messages</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Similar styling to chat but different layout */
        .private-chat-layout {
            display: flex;
            height: calc(100vh - 64px);
            background: #f3f4f6;
        }
        
        /* Users sidebar */
        .users-sidebar {
            width: 300px;
            background: white;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }
        
        .users-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .users-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .users-list {
            flex: 1;
            overflow-y: auto;
        }
        
        .user-item {
            display: flex;
            align-items: center;
            padding: 15px;
            cursor: pointer;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .user-item:hover {
            background: #f3f4f6;
        }
        
        .user-item.active {
            background: #e8f0fe;
            border-left-color: #1a73e8;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #1a73e8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 12px;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-weight: 600;
            color: #1f2937;
        }
        
        .user-preview {
            font-size: 12px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .unread-badge {
            background: #1a73e8;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        /* Main chat area - similar to before */
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
        }
        
        .chat-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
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
        
        .message-read-status {
            font-size: 10px;
            margin-left: 5px;
            color: #9ca3af;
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
            cursor: pointer;
        }
        
        .send-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')
        
        <div class="private-chat-layout">
            <!-- Users Sidebar -->
            <div class="users-sidebar">
                <div class="users-header">
                    <h2>Direct Messages 💬</h2>
                    <p class="text-xs text-gray-500 mt-1">Click on any user to start chatting</p>
                </div>
                
                <div class="users-list" id="users-list">
                    @forelse($users as $user)
                        <div class="user-item {{ $selectedUser && $user->id == $selectedUser->id ? 'active' : '' }}"
                            onclick="selectUser({{ $user->id }})"
                            data-user-id="{{ $user->id }}">
                            <div class="user-avatar" style="background: {{ $user->unread_count > 0 ? '#dc2626' : '#1a73e8' }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">
                                    {{ $user->name }}
                                    @if($user->unread_count > 0)
                                        <span class="unread-badge">{{ $user->unread_count }}</span>
                                    @endif
                                </div>
                                <div class="user-preview" id="preview-{{ $user->id }}">
                                    {{ $user->preview }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="user-item">
                            <div class="user-info">
                                <div class="user-name">No other users found</div>
                                <div class="user-preview">There are no other users to chat with</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Main Chat Area -->
            <div class="chat-main">
                @if($selectedUser)
                    <div class="chat-header">
                        <h3>Chat with <strong>{{ $selectedUser->name }}</strong></h3>
                        <p class="text-sm text-gray-500">Private conversation</p>
                    </div>
                    
                    <div class="messages-container" id="messages-container">
                        @foreach($messages as $message)
                            <div class="message {{ $message->sender_id == auth()->id() ? 'message-own' : '' }}">
                                <div class="message-bubble">
                                    @if($message->sender_id != auth()->id())
                                        <div class="message-sender">{{ $message->sender->name }}</div>
                                    @endif
                                    <div>{{ $message->message }}</div>
                                    <div class="message-time">
                                        {{ $message->time_formatted }}
                                        @if($message->sender_id == auth()->id() && $message->is_read)
                                            <span class="message-read-status">✓✓</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="chat-input-area">
                        <div class="chat-input-form">
                            <input type="text" 
                                   class="chat-input" 
                                   id="message-input" 
                                   placeholder="Type your private message..."
                                   autocomplete="off">
                            <button class="send-button" id="send-button" onclick="sendPrivateMessage()">
                                Send Privately 🔒
                            </button>
                        </div>
                    </div>
                @else
                    <div class="chat-header">
                        <h3>No conversation selected</h3>
                        <p>Click on a user to start a private chat!</p>
                    </div>
                    <div class="messages-container" style="text-align: center; padding: 40px;">
                        <p>💬 Select someone from the list to start a private conversation</p>
                    </div>
                @endif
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
        
        let currentReceiver = null;
        
        @if($selectedUser)
            currentReceiver = {
                id: {{ $selectedUser->id }},
                name: "{{ $selectedUser->name }}"
            };
        @endif
        
        console.log('👤 Logged in as:', currentUser.name);
        if (currentReceiver) {
            console.log('💬 Chatting with:', currentReceiver.name);
        }

        // ===========================================
        // SETUP ECHO (Listen for private messages)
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

        // Listen to MY public channel (messages sent to me) - NO MORE PRIVATE!
        window.Echo.channel('private.' + currentUser.id)
            .listen('.private-message.sent', (data) => {
                console.log('🔒 PRIVATE MESSAGE RECEIVED!', data);
                
                // If I'm currently chatting with the sender, show the message
                if (currentReceiver && data.sender.id === currentReceiver.id) {
                    addMessageToChat(data, false);
                }
                
                // Update user preview
                updateUserPreview(data.sender.id, data.message, data.sender.name, false);
                
                // Show toast notification
                showToast('🔒 Private message from ' + data.sender.name);
                
                // Update unread count
                updateUnreadCount(data.sender.id);
            });

        // ===========================================
        // SEND PRIVATE MESSAGE
        // ===========================================
        
        function sendPrivateMessage() {
            if (!currentReceiver) {
                alert('Please select a user to chat with first!');
                return;
            }
            
            const messageInput = $('#message-input');
            const message = messageInput.val().trim();
            
            if (!message) return;
            
            // Disable button
            $('#send-button').prop('disabled', true).text('Sending...');
            
            // Create temporary message
            const tempMessage = {
                id: 'temp-' + Date.now(),
                message: message,
                time_formatted: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                sender: {
                    id: currentUser.id,
                    name: currentUser.name
                },
                is_read: false
            };
            
            // Add to chat immediately
            addMessageToChat(tempMessage, true);
            
            // Clear input
            messageInput.val('');
            
            // Send to server
            $.ajax({
                url: '/send-private-message',
                method: 'POST',
                data: {
                    receiver_id: currentReceiver.id,
                    message: message,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('✅ Private message sent:', response);
                    
                    // Remove temporary message
                    $(`#message-${tempMessage.id}`).remove();
                    
                    // Add real message
                    addMessageToChat(response.message, true);
                    
                    // Update preview
                    updateUserPreview(currentReceiver.id, message);
                },
                error: function(error) {
                    console.error('❌ Error sending message:', error);
                    alert('Failed to send message. Please try again.');
                    $(`#message-${tempMessage.id}`).remove();
                },
                complete: function() {
                    $('#send-button').prop('disabled', false).text('Send Privately 🔒');
                    messageInput.focus();
                }
            });
        }

        // ===========================================
        // SELECT USER TO CHAT WITH
        // ===========================================
        
        function selectUser(userId) {
            console.log('💬 Selecting user:', userId);
            
            // Show loading
            $('#messages-container').html('<div class="loader"></div>');
            
            // Update active user in sidebar
            $('.user-item').removeClass('active');
            $(`.user-item[data-user-id="${userId}"]`).addClass('active');
            
            // Get messages
            $.ajax({
                url: `/private-messages/${userId}`,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(data) {
                    console.log('📚 Loaded messages for user:', data.user.name);
                    
                    // Update current receiver
                    currentReceiver = {
                        id: data.user.id,
                        name: data.user.name
                    };
                    
                    // Update header
                    $('.chat-header').html(`
                        <h3>Chat with <strong>${data.user.name}</strong></h3>
                        <p class="text-sm text-gray-500">Private conversation</p>
                    `);
                    
                    // Clear and add messages
                    $('#messages-container').empty();
                    
                    if (data.messages.length === 0) {
                        $('#messages-container').html(`
                            <div style="text-align: center; color: #666; padding: 40px;">
                                👋 No messages yet. Start the conversation!
                            </div>
                        `);
                    } else {
                        data.messages.forEach(message => {
                            const isOwn = message.sender_id === currentUser.id;
                            addMessageToChat(message, isOwn);
                        });
                    }
                    
                    // Show input area
                    $('.chat-input-area').show();
                    
                    // Focus input
                    $('#message-input').focus();
                },
                error: function(xhr) {
                    console.error('❌ Error loading messages:', xhr);
                    $('#messages-container').html(`
                        <div style="text-align: center; color: #dc2626; padding: 40px;">
                            ❌ Error loading messages. Please try again.
                        </div>
                    `);
                }
            });
        }

        // ===========================================
        // ADD MESSAGE TO CHAT
        // ===========================================
        
        function addMessageToChat(messageData, isOwn) {
            const messagesContainer = $('#messages-container');
            
            // Remove "no messages" message if it exists
            if (messagesContainer.children().length === 1 && messagesContainer.text().includes("No messages")) {
                messagesContainer.empty();
            }
            
            const senderName = messageData.sender?.name || messageData.sender_name;
            
            const messageHtml = `
                <div class="message ${isOwn ? 'message-own' : ''}" id="message-${messageData.id}">
                    <div class="message-bubble">
                        ${!isOwn ? `<div class="message-sender">${escapeHtml(senderName)}</div>` : ''}
                        <div>${escapeHtml(messageData.message)}</div>
                        <div class="message-time">
                            ${messageData.time_formatted || 'just now'}
                            ${isOwn && messageData.is_read ? '<span class="message-read-status">✓✓</span>' : ''}
                        </div>
                    </div>
                </div>
            `;
            
            messagesContainer.append(messageHtml);
            messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
        }

        // ===========================================
        // UPDATE USER PREVIEW
        // ===========================================
        
        function updateUserPreview(userId, message) {
            const preview = $(`#preview-${userId}`);
            if (preview.length) {
                const shortMessage = message.length > 30 ? message.substring(0, 30) + '...' : message;
                preview.text(`You: ${shortMessage}`);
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
        
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.innerHTML = `
                <div class="toast-content">
                    <div class="toast-emoji">🔒</div>
                    <div class="toast-text">
                        <div class="toast-message">${message}</div>
                    </div>
                </div>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Enter key to send
        $('#message-input').keypress(function(e) {
            if (e.which == 13 && !e.shiftKey) {
                e.preventDefault();
                sendPrivateMessage();
            }
        });
        
        // Show input area if there's a receiver
        @if(!$selectedUser)
            $('.chat-input-area').hide();
        @endif

        console.log('✅ Private Chat Ready! 🔒');

        
    </script>

    <script>
        // ===========================================
        // UPDATE USER PREVIEW IN REAL-TIME
        // ===========================================

        function updateUserPreview(userId, message, senderName, isOwn = false) {
            const preview = $(`#preview-${userId}`);
            if (preview.length) {
                const shortMessage = message.length > 30 ? message.substring(0, 30) + '...' : message;
                
                if (isOwn) {
                    preview.text(`You: ${shortMessage}`);
                } else {
                    preview.text(`${senderName}: ${shortMessage}`);
                }
            }
            
            // Also update the user item order (move to top if needed)
            const userItem = $(`.user-item[data-user-id="${userId}"]`);
            const usersList = $('#users-list');
            
            // Move this user to the top of the list
            userItem.detach();
            usersList.prepend(userItem);
            userItem.addClass('active').siblings().removeClass('active');
        }

        // Update the private message listener to update previews
        window.Echo.private('private-message.' + currentUser.id)
            .listen('.private-message.sent', (data) => {
                console.log('🔒 PRIVATE MESSAGE RECEIVED!', data);
                
                // Update user preview (not own message)
                updateUserPreview(data.sender.id, data.message, data.sender.name, false);
                
                // If I'm currently chatting with the sender, show the message
                if (currentReceiver && data.sender.id === currentReceiver.id) {
                    addMessageToChat(data, false);
                }
                
                // Show toast notification
                showToast('🔒 Private message from ' + data.sender.name);
                
                // Update unread count in sidebar
                updateUnreadCount(data.sender.id);
            });

        // Update the send message function to update preview
        function sendPrivateMessage() {
            if (!currentReceiver) {
                alert('Please select a user to chat with first!');
                return;
            }
            
            const messageInput = $('#message-input');
            const message = messageInput.val().trim();
            
            if (!message) return;
            
            $('#send-button').prop('disabled', true).text('Sending...');
            
            const tempMessage = {
                id: 'temp-' + Date.now(),
                message: message,
                time_formatted: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                sender: {
                    id: currentUser.id,
                    name: currentUser.name
                },
                is_read: false
            };
            
            addMessageToChat(tempMessage, true);
            messageInput.val('');
            
            // Update preview immediately for yourself
            updateUserPreview(currentReceiver.id, message, currentUser.name, true);
            
            $.ajax({
                url: '/send-private-message',
                method: 'POST',
                data: {
                    receiver_id: currentReceiver.id,
                    message: message,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('✅ Private message sent:', response);
                    $(`#message-${tempMessage.id}`).remove();
                    addMessageToChat(response.message, true);
                    
                    // Update preview again with real data
                    updateUserPreview(currentReceiver.id, response.message.message, currentUser.name, true);
                },
                error: function(error) {
                    console.error('❌ Error sending message:', error);
                    alert('Failed to send message. Please try again.');
                    $(`#message-${tempMessage.id}`).remove();
                },
                complete: function() {
                    $('#send-button').prop('disabled', false).text('Send Privately 🔒');
                    messageInput.focus();
                }
            });
        }

        // Function to update unread count
        function updateUnreadCount(userId) {
            const userItem = $(`.user-item[data-user-id="${userId}"]`);
            const avatar = userItem.find('.user-avatar');
            const nameDiv = userItem.find('.user-name');
            
            // Get current unread count from badge
            let currentBadge = nameDiv.find('.unread-badge');
            let currentCount = currentBadge.length ? parseInt(currentBadge.text()) : 0;
            let newCount = currentCount + 1;
            
            if (currentBadge.length) {
                currentBadge.text(newCount);
            } else {
                nameDiv.append(`<span class="unread-badge">1</span>`);
            }
            
            // Change avatar color to red for unread
            avatar.css('background', '#dc2626');
            
            // Move user to top of list
            const usersList = $('#users-list');
            userItem.detach();
            usersList.prepend(userItem);
        }
    </script>
</body>
</html>