        </div>
        <div class="footer">
            <p class="">
                DevPinokio &copy 2025 - <?=  date('Y'); ?>
                <i class="fas fa-car">
                    Irna Rental Car
                </i>
            </p> 
        </div>
        <!-- /.wrapper -->

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Bootstrap 4 -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- AdminLTE App -->
        <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- Pusher JS (client) - required for real-time chat/notifications -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <?php
    // Ensure session is active and $auth / $currentUser are available in footer scope
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($auth)) {
        $auth = App\Auth::getInstance();
    }
    $currentUser = $auth->getCurrentUser();
    // Normalize role for tolerant checks (handle casing/whitespace differences)
    $currentRole = strtolower(trim((string) ($currentUser['role'] ?? '')));
    ?>
    <script>
        // Initialize a single global Pusher client so all inline scripts can use it
        (function() {
            try {
                if (typeof Pusher !== 'undefined') {
                    // Use window.pusher to make it globally available
                    window.pusher = window.pusher || new Pusher('<?= htmlspecialchars(App\Config::get('PUSHER_KEY')) ?>', {
                        cluster: '<?= htmlspecialchars(App\Config::get('PUSHER_CLUSTER')) ?>',
                        encrypted: true
                    });
                    // Also create a global `pusher` var for older inline scripts that reference it
                    if (typeof pusher === 'undefined') {
                        var pusher = window.pusher;
                    }
                } else {
                    console.warn('Pusher client not loaded');
                }
            } catch (e) {
                console.error('Error initializing Pusher:', e);
            }
        })();
    </script>
        
    <?php if ($auth->isLoggedIn() && $currentRole === 'member'): ?>
        <!-- Chat Widget for Members -->
        <div class="chat-widget" style="display: none;">
            <div class="chat-widget-header">
                <h5 class="m-0">Live Chat Support</h5>
            </div>
            <div class="chat-widget-body">
                <div class="chat-messages p-3" style="height: 300px; overflow-y: auto;">
                    <!-- Chat messages will be loaded here -->
                </div>
                <div class="chat-input p-2 border-top">
                    <form id="chat-form" class="d-flex">
                        <input type="text" class="form-control mr-2" placeholder="Type a message...">
                        <button type="submit" class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>
        </div>

        <script>

            // Chat widget toggle
            const chatToggle = document.createElement('button');
            chatToggle.className = 'btn btn-primary chat-toggle';
            chatToggle.style.position = 'fixed';
            chatToggle.style.bottom = '20px';
            chatToggle.style.right = '20px';
            chatToggle.innerHTML = '<i class="fas fa-comments"></i>';
            document.body.appendChild(chatToggle);

            const chatWidget = document.querySelector('.chat-widget');
            chatToggle.addEventListener('click', () => {
                chatWidget.style.display = chatWidget.style.display === 'none' ? 'block' : 'none';
                if (chatWidget.style.display === 'block') {
                    loadChatMessages();
                }
            });

            // Initialize chat functionality
            async function loadChatMessages() {
                try {
                    const response = await fetch('/irna_site/public/api/chat/messages');
                    const messages = await response.json();
                    if (messages.success) {
                        updateChatMessages(messages.messages);
                    }
                } catch (error) {
                    console.error('Error loading messages:', error);
                }
            }

            function updateChatMessages(messages) {
                const chatMessages = document.querySelector('.chat-messages');
                chatMessages.innerHTML = messages.map(msg => `
                    <div class="message ${msg.sender_id === <?= (int) ($currentUser['id'] ?? 0) ?> ? 'text-right' : ''}">
                        <small class="text-muted">${msg.sender_name}</small>
                        <p class="mb-1">${msg.message}</p>
                        <small class="text-muted">${msg.created_at}</small>
                    </div>
                `).join('');
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Chat form submission
            const chatForm = document.getElementById('chat-form');
            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const input = chatForm.querySelector('input');
                const message = input.value.trim();
                
                if (message) {
                    try {
                        const response = await fetch('/irna_site/public/api/chat/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ message })
                        });
                        
                        if (response.ok) {
                            input.value = '';
                            loadChatMessages();
                        }
                    } catch (error) {
                        console.error('Error sending message:', error);
                        toastr.error('Failed to send message');
                    }
                }
            });

            // Subscribe to chat channel
            const chatChannel = window.pusher ? window.pusher.subscribe('chat-channel') : null;
            if (chatChannel) {
                chatChannel.bind('new-message', function(data) {
                    loadChatMessages();
                });
            }
        </script>
        <?php endif; ?>

        <?php if ($auth->isAdmin()): ?>
        <script>

            // Subscribe to notifications channel
            const notificationsChannel = window.pusher ? window.pusher.subscribe('notifications-channel') : null;
            if (notificationsChannel) {
                // Listen for notification events (server triggers 'new-notification')
                notificationsChannel.bind('new-notification', function(data) {
                    loadNotifications();
                    updateNotificationCount();
                });
            }

            async function loadNotifications() {
                try {
                    const response = await fetch('/irna_site/public/api/notifications');
                    const notifications = await response.json();
                    updateNotificationsMenu(notifications);
                } catch (error) {
                    console.error('Error loading notifications:', error);
                }
            }

            async function updateNotificationCount() {
                try {
                    const response = await fetch('/irna_site/public/api/notifications/count');
                    const data = await response.json();
                    document.querySelector('.notification-count').textContent = data.count;
                } catch (error) {
                    console.error('Error updating notification count:', error);
                }
            }

            function updateNotificationsMenu(notifications) {
                const menu = document.querySelector('.notifications-menu');
                if (notifications.length === 0) {
                    menu.innerHTML = '<span class="dropdown-header">No new messages</span>';
                    return;
                }

        menu.innerHTML = notifications.map(notification => `
            <a href="/irna_site/public/chat/admin?user_id=${notification.sender_id}" class="dropdown-item">
                        <i class="fas fa-envelope mr-2"></i> New message from ${notification.sender_name || 'Support'}
                        <span class="float-right text-muted text-sm">${notification.created_at}</span>
                    </a>
                `).join('') + '<div class="dropdown-divider"></div>' +
                // Point to the admin chat / notifications page (existing route)
                '<a href="/irna_site/public/chat/admin" class="dropdown-item dropdown-footer">See All Notifications</a>';
            }

            // Load initial notifications
            loadNotifications();
            updateNotificationCount();
        </script>
        <?php endif; ?>
    </body>
</html>