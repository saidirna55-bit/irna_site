<?php
$pageTitle = "Chat Management";
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Chat Management</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Conversations</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="conversations-list-container">
                                <div class="list-group" id="conversationsList">
                                    <!-- Conversations will be loaded here as list-group items -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card direct-chat">
                        <div class="card-header">
                            <h3 class="card-title">Chat Messages</h3>
                        </div>
                        <div class="card-body">
                            <div class="direct-chat-messages" id="chatMessages">
                                <?php foreach ($messages as $message): ?>
                                <div class="direct-chat-msg <?= $message['sender_id'] === $auth->getCurrentUser()['id'] ? 'right' : '' ?>">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name <?= $message['sender_id'] === $auth->getCurrentUser()['id'] ? 'float-right' : 'float-left' ?>">
                                            <?= htmlspecialchars($message['sender_name']) ?>
                                        </span>
                                        <span class="direct-chat-timestamp <?= $message['sender_id'] === $auth->getCurrentUser()['id'] ? 'float-left' : 'float-right' ?>">
                                            <?= htmlspecialchars(date('M j, Y g:i A', strtotime($message['created_at']))) ?>
                                        </span>
                                    </div>
                                    <div class="direct-chat-text">
                                        <?= htmlspecialchars($message['message']) ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="card-footer" id="chatInput" style="display: <?= !empty($messages) ? 'block' : 'none' ?>">
                            <form id="adminReplyForm">
                                <div class="input-group">
                                    <input type="text" name="message" placeholder="Type Message ..." class="form-control">
                                    <span class="input-group-append">
                                        <button type="submit" class="btn btn-primary">Send</button>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Initialize Pusher (wait until the footer has created the global `pusher` instance)
function initPusherSubscriptions() {
    if (typeof window.pusher === 'undefined' || !window.pusher) {
        // retry shortly until pusher is available
        setTimeout(initPusherSubscriptions, 100);
        return;
    }

    const chatChannel = window.pusher.subscribe('chat-channel');
    chatChannel.bind('new-message', function(data) {
        if (currentUserId && (data.sender_id === currentUserId || data.receiver_id === currentUserId)) {
            loadMessages(currentUserId);
        }
        loadConversations();
    });
}

document.addEventListener('DOMContentLoaded', initPusherSubscriptions);

let currentUserId = <?= $userId ?: 'null' ?>;

async function loadConversations() {
    try {
        const response = await fetch('/irna_site/public/api/chat/conversations');
        const data = await response.json();

        const conversationsList = document.getElementById('conversationsList');
        conversationsList.innerHTML = data.conversations.map(conv => `
            <a href="#" class="list-group-item list-group-item-action user-item ${currentUserId === conv.user_id ? 'active' : ''}" 
                onclick="selectConversation(${conv.user_id}); return false;" data-user-id="${conv.user_id}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="mr-2">
                        <strong class="d-block">${conv.user_name}</strong>
                        <small class="text-muted d-block text-truncate" style="max-width:220px">${conv.last_message}</small>
                    </div>
                    <small class="text-muted ml-auto text-nowrap">${conv.last_message_time}</small>
                </div>
            </a>
        `).join('');
    } catch (error) {
        console.error('Error loading conversations:', error);
    }
}

async function loadMessages(userId) {
    try {
        const response = await fetch(`/irna_site/public/api/chat/messages?user_id=${userId}`);
        const data = await response.json();
        
        if (data.success) {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.innerHTML = data.messages.map(msg => `
                <div class="direct-chat-msg ${msg.sender_id === <?= $auth->getCurrentUser()['id'] ?> ? 'right' : ''}">
                    <div class="direct-chat-infos clearfix">
                        <span class="direct-chat-name ${msg.sender_id === <?= $auth->getCurrentUser()['id'] ?> ? 'float-right' : 'float-left'}">
                            ${msg.sender_name}
                        </span>
                        <span class="direct-chat-timestamp ${msg.sender_id === <?= $auth->getCurrentUser()['id'] ?> ? 'float-left' : 'float-right'}">
                            ${new Date(msg.created_at).toLocaleString()}
                        </span>
                    </div>
                    <div class="direct-chat-text">
                        ${msg.message}
                    </div>
                </div>
            `).join('');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

function selectConversation(userId) {
    currentUserId = userId;
    document.getElementById('chatInput').style.display = 'block';
    loadMessages(userId);
    
    // Update URL without reloading
    window.history.pushState({}, '', `/chat/admin?user_id=${userId}`);
    
    // Update active state in conversations list
    document.querySelectorAll('.user-item').forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('data-user-id') === userId.toString()) {
            item.classList.add('active');
        }
    });
}

// Handle admin reply form submission
document.getElementById('adminReplyForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!currentUserId) return;

    const form = e.target;
    const input = form.querySelector('input[name="message"]');
    const message = input.value.trim();
    
    if (message) {
        try {
            const response = await fetch('/irna_site/public/api/chat/reply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    user_id: currentUserId,
                    message: message
                })
            });
            
            const result = await response.json();
            if (result.success) {
                input.value = '';
                loadMessages(currentUserId);
            } else {
                toastr.error(result.message);
            }
        } catch (error) {
            console.error('Error sending reply:', error);
            toastr.error('Failed to send message');
        }
    }
});

// Initial load
loadConversations();
if (currentUserId) {
    loadMessages(currentUserId);
}
</script>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>