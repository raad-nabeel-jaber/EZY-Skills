@extends('layouts.pagenavbar')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
@endsection

@section('content')
    <div class="decorative-arrows">
        <div class="arrow-group">
            <div class="arrow"></div>
            <div class="arrow"></div>
            <div class="arrow"></div>
        </div>
        <div class="arrow-group">
            <div class="arrow"></div>
            <div class="arrow"></div>
            <div class="arrow"></div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Chat <span>Assistant</span></h1>
            </div>

            <!-- Chatbot Messages Container -->
            <div class="chat-container">
                <div class="messages" id="messages">
                    <!-- Messages will appear here -->
                </div>
                
                <div class="message-input">
                    <input type="text" id="messageInput" placeholder="Ask me anything..." maxlength="1000">
                    <button id="sendBtn" onclick="sendMessage()">Send</button>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <button class="action-btn" onclick="sendQuickMessage('Tell me about your courses')">
                        📚 Courses Info
                    </button>
                    <button class="action-btn" onclick="sendQuickMessage('How do I enroll?')">
                        📝 How to Enroll
                    </button>
                    <button class="action-btn" onclick="sendQuickMessage('What are the prices?')">
                        💰 Pricing
                    </button>
                    <button class="action-btn" onclick="sendQuickMessage('Contact support')">
                        📞 Support
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="decorative-circle"></div>

    <script>
        let currentUserId = null;
        
        @auth
            currentUserId = {{ Auth::user()->id }};
        @endauth

        // Initialize Echo if it exists
        function initializeEcho() {
            if (typeof window.Echo !== 'undefined') {
                return true;
            }
            return false;
        }

        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }
            
            if (message && currentUserId) {
                console.log('Sending message:', message);
                
                // Add user message immediately for better UX
                addMessage({
                    user: { name: 'You' },
                    message: message,
                    timestamp: new Date().toISOString()
                }, 'sent');
                
                // Send to server
                fetch('/notifications/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        message: message,
                        chat_room: 'chatbot'
                    })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    input.value = '';
                    
                    // Add bot response from server data
                    if (data.bot_response) {
                        addMessage(data.bot_response, 'bot');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Show error message to user
                    addMessage({
                        user: { name: 'System' },
                        message: 'Error sending message. Please try again.',
                        timestamp: new Date().toISOString()
                    }, 'system');
                });
            } else {
                console.log('Cannot send message - missing user ID or message');
            }
        }

        function sendQuickMessage(message) {
            document.getElementById('messageInput').value = message;
            sendMessage();
        }

        function addMessage(data, type) {
            const messagesDiv = document.getElementById('messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            
            const time = new Date(data.timestamp).toLocaleTimeString();
            
            messageDiv.innerHTML = `
                <div class="message-content">
                    <strong>${data.user.name}:</strong> ${data.message}
                </div>
                <div class="message-time">${time}</div>
            `;
            
            messagesDiv.appendChild(messageDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        // Listen for Enter key
        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Listen for real-time messages via Pusher
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, currentUserId:', currentUserId);
            console.log('Echo available:', typeof window.Echo !== 'undefined');
            
            if (initializeEcho() && currentUserId) {
                console.log('Setting up Echo channels...');
                
                window.Echo.private('user.' + currentUserId)
                    .listen('.new.message', (data) => {
                        console.log('Received private message:', data);
                        // Determine message type based on user ID
                        const messageType = data.user.id === currentUserId ? 'sent' : 
                                           (data.user.id === 0 ? 'bot' : 'received');
                        addMessage(data, messageType);
                    })
                    .error((error) => {
                        console.error('Private channel error:', error);
                    });

                window.Echo.channel('app')
                    .listen('.new.message', (data) => {
                        console.log('Received public message:', data);
                        // Show messages from other users and bot
                        if (data.user.id !== currentUserId) {
                            const messageType = data.user.id === 0 ? 'bot' : 'received';
                            addMessage(data, messageType);
                        }
                    })
                    .error((error) => {
                        console.error('Public channel error:', error);
                    });

                // Welcome message
                addMessage({
                    user: { name: 'Assistant' },
                    message: 'Hello! I\'m your course assistant. How can I help you today?',
                    timestamp: new Date().toISOString()
                }, 'bot');
            } else {
                console.log('Echo not available or no user ID');
                // Still show welcome message
                addMessage({
                    user: { name: 'Assistant' },
                    message: 'Hello! I\'m your course assistant. How can I help you today?',
                    timestamp: new Date().toISOString()
                }, 'bot');
            }
        });
    </script>
@endsection

