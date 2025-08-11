@extends('layouts.admin')

@section('title', 'Messages - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
.admin-container {
    display: flex;
    min-height: 100vh;
    background: #f8f9fa;
}

.admin-sidebar {
    width: 280px;
    background: linear-gradient(135deg, #4b0082, #6a0dad);
    color: white;
    padding: 2rem 0;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    z-index: 1000;
}

.admin-main {
    flex: 1;
    margin-left: 280px;
    padding: 2rem;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header-welcome h1 {
    font-size: 2rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 0.5rem;
}

.header-welcome p {
    color: #666;
    margin: 0;
}

.messages-container {
    display: flex;
    height: calc(100vh - 200px);
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.conversations-panel {
    width: 350px;
    border-right: 1px solid #eee;
    display: flex;
    flex-direction: column;
}

.conversations-header {
    padding: 1.5rem;
    border-bottom: 1px solid #eee;
    background: #f8f9fa;
}

.conversations-header h3 {
    margin: 0;
    color: #4b0082;
    font-weight: 600;
}

.conversations-search {
    margin-top: 1rem;
    position: relative;
}

.conversations-search input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}

.conversations-search i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.conversations-filter {
    margin-top: 1rem;
}

.conversations-filter select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}

.conversations-list {
    flex: 1;
    overflow-y: auto;
    padding: 0;
    margin: 0;
    list-style: none;
}

.conversation-item {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: all 0.3s ease;
}

.conversation-item:hover {
    background: #f8f9fa;
}

.conversation-item.active {
    background: #e3f2fd;
    border-left: 4px solid #f4005e;
}

.conversation-item.unread {
    background: #fff3cd;
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.conversation-name {
    font-weight: 600;
    color: #333;
    margin: 0;
}

.conversation-time {
    font-size: 0.8rem;
    color: #666;
}

.conversation-preview {
    font-size: 0.9rem;
    color: #666;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.conversation-badge {
    background: #f4005e;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 0.5rem;
}

.chat-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chat-header {
    padding: 1.5rem;
    border-bottom: 1px solid #eee;
    background: #f8f9fa;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-user-info h4 {
    margin: 0;
    color: #4b0082;
    font-weight: 600;
}

.chat-user-info p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.chat-actions {
    display: flex;
    gap: 0.5rem;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1.5rem;
    background: #f8f9fa;
}

.message {
    margin-bottom: 1rem;
    display: flex;
    flex-direction: column;
}

.message.sent {
    align-items: flex-end;
}

.message.received {
    align-items: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 1rem;
    border-radius: 15px;
    position: relative;
}

.message.sent .message-content {
    background: #f4005e;
    color: white;
    border-bottom-right-radius: 5px;
}

.message.received .message-content {
    background: white;
    color: #333;
    border: 1px solid #eee;
    border-bottom-left-radius: 5px;
}

.message-time {
    font-size: 0.8rem;
    color: #666;
    margin-top: 0.25rem;
}

.message.sent .message-time {
    text-align: right;
}

.message.received .message-time {
    text-align: left;
}

.chat-input {
    padding: 1.5rem;
    border-top: 1px solid #eee;
    background: white;
}

.chat-input-form {
    display: flex;
    gap: 1rem;
    align-items: flex-end;
}

.chat-input textarea {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    resize: none;
    font-family: inherit;
    font-size: 0.9rem;
}

.chat-input textarea:focus {
    outline: none;
    border-color: #f4005e;
}

.chat-input-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-send {
    background: #f4005e;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-send:hover {
    background: #d1004e;
    transform: translateY(-1px);
}

.btn-attach {
    background: #6c757d;
    color: white;
    border: none;
    padding: 0.75rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-attach:hover {
    background: #5a6268;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h4 {
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin: 0;
    text-align: center;
}

@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.active {
        transform: translateX(0);
    }
    
    .admin-main {
        margin-left: 0;
    }
    
    .messages-container {
        flex-direction: column;
        height: calc(100vh - 150px);
    }
    
    .conversations-panel {
        width: 100%;
        height: 200px;
        border-right: none;
        border-bottom: 1px solid #eee;
    }
    
    .chat-panel {
        flex: 1;
    }
}

/* Ensure SweetAlert appears above everything */
.swal-container-high-z {
    z-index: 99999 !important;
}
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <div class="header-welcome">
                <h1>Messages</h1>
                <p class="text-muted">Manage customer conversations</p>

            </div>
            <div class="header-actions">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                    <i class="fas fa-plus"></i> New Message
                </button>
            </div>
        </header>

        <div class="messages-container">
            <!-- Conversations Panel -->
            <div class="conversations-panel">
                <div class="conversations-header">
                    <h3>Conversations</h3>
                    <div class="conversations-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search conversations..." id="searchConversations">
                    </div>
                    <div class="conversations-filter">
                        <select id="filterConversations">
                            <option value="all">All Conversations</option>
                            <option value="unread">Unread</option>
                            <option value="read">Read</option>
                        </select>
                    </div>
                </div>
                <ul class="conversations-list" id="conversationsList">
                    <!-- Conversations will be loaded here -->
                </ul>
            </div>

            <!-- Chat Panel -->
            <div class="chat-panel">
                <div class="chat-header" id="chatHeader" style="display: none;">
                    <div class="chat-user-info">
                        <h4 id="chatUserName">Select a conversation</h4>
                        <p id="chatUserEmail"></p>
                    </div>
                    <div class="chat-actions">
                        <button class="btn btn-sm btn-outline-secondary" id="refreshChat">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                
                <div class="chat-messages" id="chatMessages">
                    <div class="empty-state">
                        <i class="fas fa-comments"></i>
                        <h4>No Conversation Selected</h4>
                        <p>Choose a conversation from the list to start messaging</p>
                    </div>
                </div>
                
                <div class="chat-input" id="chatInput" style="display: none;">
                    <form id="messageForm" enctype="multipart/form-data">
                        <div class="chat-input-form">
                            <textarea id="messageText" placeholder="Type your message..." rows="3"></textarea>
                            <div class="chat-input-actions">
                                <button type="button" class="btn btn-attach" id="attachFile">
                                    <i class="fas fa-paperclip"></i>
                                </button>
                                <button type="submit" class="btn btn-send">
                                    <i class="fas fa-paper-plane"></i> Send
                                </button>
                            </div>
                        </div>
                        <input type="file" id="fileInput" style="display: none;" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- New Message Modal -->
<div class="modal fade" id="newMessageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="newMessageForm">
                    <div class="mb-3">
                        <label for="recipientSelect" class="form-label">Select Recipient</label>
                        <select class="form-select" id="recipientSelect" required>
                            <option value="">Choose a customer...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="newMessageText" class="form-label">Message</label>
                        <textarea class="form-control" id="newMessageText" rows="4" placeholder="Type your message..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="newMessageFile" class="form-label">Attachment (optional)</label>
                        <input type="file" class="form-control" id="newMessageFile" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="newMessageForm" class="btn btn-primary">Send Message</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Fallback CDN for SweetAlert -->
<script>
if (typeof Swal === 'undefined') {
    console.warn('Primary SweetAlert CDN failed, loading fallback...');
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.12/sweetalert2.min.js';
    script.onload = function() {
        console.log('Fallback SweetAlert loaded');
    };
    document.head.appendChild(script);
}
</script>
<script>
// SweetAlert Toast Function
function showToast(message, type = 'success') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            container: 'swal-container-high-z'
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    Toast.fire({
        icon: type,
        title: message
    });
}

let currentConversation = null;
let conversations = [];

// Load conversations on page load
document.addEventListener('DOMContentLoaded', function() {
    loadConversations();
    loadUsers();
});

// Load conversations
function loadConversations() {
    console.log('Loading conversations...');
    fetch('{{ route("admin.messages.conversations") }}', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.status === 'success') {
            conversations = data.conversations;
            console.log('Conversations count:', conversations.length);
            displayConversations(conversations);
        } else {
            console.error('API returned error:', data);
        }
    })
    .catch(error => {
        console.error('Error loading conversations:', error);
    });
}

// Display conversations
function displayConversations(conversations) {
    const conversationsList = document.getElementById('conversationsList');
    conversationsList.innerHTML = '';
    
    if (conversations.length === 0) {
        conversationsList.innerHTML = `
            <li class="conversation-item">
                <div class="text-center py-4">
                    <i class="fas fa-comments fa-2x text-muted"></i>
                    <p class="mt-2 mb-0 text-muted">No conversations yet</p>
                </div>
            </li>
        `;
        return;
    }
    
    conversations.forEach(conv => {
        const li = document.createElement('li');
        li.className = `conversation-item ${conv.unread_count > 0 ? 'unread' : ''}`;
        li.dataset.userId = conv.sender_id;
        
        const time = new Date(conv.last_message_time).toLocaleString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            month: 'short',
            day: 'numeric',
            hour12: true
        });
        
        li.innerHTML = `
            <div class="conversation-header">
                <h5 class="conversation-name">${conv.sender_name}</h5>
                <span class="conversation-time">${time}</span>
            </div>
            <p class="conversation-preview">${conv.last_message}</p>
            ${conv.unread_count > 0 ? `<span class="conversation-badge">${conv.unread_count}</span>` : ''}
        `;
        
        li.addEventListener('click', () => selectConversation(conv.sender_id));
        conversationsList.appendChild(li);
    });
}

// Select conversation
function selectConversation(userId) {
    currentConversation = userId;
    
    // Update active state
    document.querySelectorAll('.conversation-item').forEach(item => {
        item.classList.remove('active');
    });
    document.querySelector(`[data-user-id="${userId}"]`).classList.add('active');
    
    // Load conversation
    loadConversation(userId);
}

// Load conversation messages
function loadConversation(userId) {
    fetch(`{{ route("admin.messages.conversation") }}?user_id=${userId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            displayChat(data.user, data.messages);
        }
    })
    .catch(error => {
        console.error('Error loading conversation:', error);
    });
}

// Display chat
function displayChat(user, messages) {
    const chatHeader = document.getElementById('chatHeader');
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    
    // Update header
    document.getElementById('chatUserName').textContent = `${user.first_name} ${user.last_name}`;
    document.getElementById('chatUserEmail').textContent = user.email;
    chatHeader.style.display = 'flex';
    
    // Display messages
    chatMessages.innerHTML = '';
    
    if (messages.length === 0) {
        chatMessages.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-comment"></i>
                <h4>No Messages Yet</h4>
                <p>Start the conversation by sending a message</p>
            </div>
        `;
    } else {
        messages.forEach(message => {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${message.sender_id == {{ auth()->id() }} ? 'sent' : 'received'}`;
            
            const time = new Date(message.created_at).toLocaleString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                month: 'short',
                day: 'numeric'
            });
            
            let attachmentHtml = '';
            if (message.attachment_url) {
                // Get original filename from message data or extract from URL
                const originalFileName = message.original_filename || message.attachment_url.split('/').pop();
                const fileExtension = originalFileName.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension);
                
                console.log('Processing attachment:', {
                    url: message.attachment_url,
                    originalFileName: originalFileName,
                    fileExtension: fileExtension,
                    isImage: isImage
                });
                
                if (isImage) {
                    attachmentHtml = `
                        <div class="message-attachment" style="margin-top: 0.5rem;">
                            <div style="max-width: 250px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #f8f9fa;">
                                <img src="${message.attachment_url}" alt="${originalFileName}" 
                                     style="width: 100%; height: auto; display: block; cursor: pointer; border-radius: 8px;"
                                     onclick="window.open('${message.attachment_url}', '_blank')"
                                     onerror="console.error('Failed to load image:', '${message.attachment_url}'); this.style.display='none'; this.parentElement.innerHTML='<div style=\\'padding: 1rem; text-align: center; color: #666;\\'>Failed to load image</div>';">
                            </div>
                        </div>
                    `;
                } else {
                    const iconClass = fileExtension === 'pdf' ? 'fa-file-pdf' : 
                                    ['doc', 'docx'].includes(fileExtension) ? 'fa-file-word' : 
                                    fileExtension === 'txt' ? 'fa-file-text' : 'fa-file';
                    
                    attachmentHtml = `
                        <div class="message-attachment" style="margin-top: 0.5rem;">
                            <a href="${message.attachment_url}" target="_blank" 
                               style="display: inline-block; padding: 0.75rem; background: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; text-decoration: none; color: #333; font-size: 1.5rem;">
                                <i class="fas ${iconClass}"></i>
                            </a>
                        </div>
                    `;
                }
            }
            
            // Only show content if it's not just "[Attachment]"
            const showContent = message.content && message.content !== '[Attachment]';
            
            messageDiv.innerHTML = `
                <div class="message-content">
                    ${showContent ? message.content : ''}
                    ${attachmentHtml}
                    <div class="message-time" style="font-size: 0.75rem; opacity: 0.8; margin-top: 0.5rem;">${time}</div>
                </div>
            `;
            
            chatMessages.appendChild(messageDiv);
        });
        
        // Scroll to bottom
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // Show input
    chatInput.style.display = 'block';
}

// Send message
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentConversation) return;
    
    const messageText = document.getElementById('messageText').value.trim();
    const fileInput = document.getElementById('fileInput');
    
    // Require either message text or file attachment
    if (!messageText && fileInput.files.length === 0) {
        alert('Please enter a message or select a file to send.');
        return;
    }
    
    const formData = new FormData();
    formData.append('receiver_id', currentConversation);
    formData.append('content', messageText || ''); // Allow empty content if there's an attachment
    
    if (fileInput.files.length > 0) {
        formData.append('attachment', fileInput.files[0]);
    }
    
    fetch('{{ route("admin.messages.send") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.status === 'success') {
            showToast('Message sent successfully!');
            document.getElementById('messageText').value = '';
            document.getElementById('fileInput').value = '';
            // Reset attach button
            const attachButton = document.getElementById('attachFile');
            attachButton.innerHTML = '<i class="fas fa-paperclip"></i>';
            attachButton.style.background = '#6c757d';
            attachButton.title = 'Attach file';
            loadConversation(currentConversation);
            loadConversations(); // Refresh conversation list
        } else {
            let errorMessage = data.message || 'Unknown error occurred';
            if (data.errors) {
                errorMessage += ' ' + Object.values(data.errors).flat().join(' ');
            }
            showToast(errorMessage, 'error');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showToast('Failed to send message. Please check console for details.', 'error');
    });
});

// Load users for new message
function loadUsers() {
    fetch('{{ route("admin.messages.users") }}', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const select = document.getElementById('recipientSelect');
            data.users.forEach(user => {
                const option = document.createElement('option');
                option.value = user.id;
                option.textContent = `${user.first_name} ${user.last_name} (${user.email})`;
                select.appendChild(option);
            });
        }
    })
    .catch(error => {
        console.error('Error loading users:', error);
    });
}

// New message form
document.getElementById('newMessageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const recipientId = document.getElementById('recipientSelect').value;
    const messageText = document.getElementById('newMessageText').value.trim();
    
    if (!recipientId || !messageText) {
        showToast('Please fill in all required fields.', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('receiver_id', recipientId);
    formData.append('content', messageText);
    
    const fileInput = document.getElementById('newMessageFile');
    if (fileInput.files.length > 0) {
        formData.append('attachment', fileInput.files[0]);
    }
    
    fetch('{{ route("admin.messages.send") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showToast('Message sent successfully!');
            // Reset form
            document.getElementById('newMessageForm').reset();
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('newMessageModal'));
            modal.hide();
            // Refresh conversations
            loadConversations();
        } else {
            showToast(data.message || 'Failed to send message', 'error');
        }
    })
    .catch(error => {
        showToast('Failed to send message.', 'error');
    });
});

// File attachment
document.getElementById('attachFile').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

// File input change handler
document.getElementById('fileInput').addEventListener('change', function() {
    const attachButton = document.getElementById('attachFile');
    if (this.files.length > 0) {
        attachButton.innerHTML = '<i class="fas fa-paperclip"></i> ' + this.files[0].name;
        attachButton.style.background = '#28a745';
        attachButton.title = 'File selected: ' + this.files[0].name;
    } else {
        attachButton.innerHTML = '<i class="fas fa-paperclip"></i>';
        attachButton.style.background = '#6c757d';
        attachButton.title = 'Attach file';
    }
});

// Search conversations
document.getElementById('searchConversations').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const filteredConversations = conversations.filter(conv => 
        conv.sender_name.toLowerCase().includes(searchTerm)
    );
    displayConversations(filteredConversations);
});

// Filter conversations
document.getElementById('filterConversations').addEventListener('change', function() {
    const filter = this.value;
    let filteredConversations = conversations;
    
    if (filter === 'unread') {
        filteredConversations = conversations.filter(conv => conv.unread_count > 0);
    } else if (filter === 'read') {
        filteredConversations = conversations.filter(conv => conv.unread_count === 0);
    }
    
    displayConversations(filteredConversations);
});

// Refresh chat
document.getElementById('refreshChat').addEventListener('click', function() {
    if (currentConversation) {
        loadConversation(currentConversation);
    }
});
</script>
@endsection
