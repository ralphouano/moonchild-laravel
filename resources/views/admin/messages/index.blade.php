@extends('layouts.admin')

@section('title', 'Messages - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* Messages-specific light helpers to align with app palette */
.bubble-sent { background: var(--primary-color); color: #fff; }
.bubble-received { background: #f3f4f6; color: #111827; }
</style>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="admin-card mb-6">
            <div class="admin-card-header">
                <div>
                    <h1 class="text-2xl font-semibold">Messages</h1>
                    <p class="text-muted">Manage customer conversations</p>
                </div>
                <div>
                    <button id="openNewMessage" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> New Message
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Conversations Panel -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Conversations</h3>
                    </div>
                    <div class="relative mt-3">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="searchConversations" type="text" placeholder="Search conversations..." class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div class="mt-3">
                        <select id="filterConversations" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="all">All Conversations</option>
                            <option value="unread">Unread</option>
                            <option value="read">Read</option>
                        </select>
                    </div>
                </div>
                <ul id="conversationsList" class="h-[75vh] overflow-y-auto">
                    <!-- Conversations loaded dynamically -->
                </ul>
            </div>

            <!-- Chat Panel -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col h-[75vh]">
                <div id="chatHeader" class="hidden px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h4 id="chatUserName" class="text-lg font-semibold text-gray-900">Select a conversation</h4>
                        <p id="chatUserEmail" class="text-sm text-gray-500"></p>
                    </div>
                    <div>
                        <button id="refreshChat" class="inline-flex items-center px-3 py-1.5 text-sm border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <div id="chatMessages" class="flex-1 overflow-y-auto px-5 py-4 bg-gray-50">
                    <div class="text-center text-gray-500 mt-16">
                        <i class="fas fa-comments text-4xl mb-3 opacity-50"></i>
                        <h4 class="text-lg font-medium">No Conversation Selected</h4>
                        <p>Choose a conversation from the list to start messaging</p>
                    </div>
                </div>

                <div id="chatInput" class="hidden border-t border-gray-200 bg-white">
                    <form id="messageForm" enctype="multipart/form-data" class="px-5 py-4 flex items-end gap-3">
                        <textarea id="messageText" rows="2" placeholder="Type your message..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"></textarea>
                        <button type="button" id="attachFile" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700">
                            <i class="fas fa-paper-plane mr-2"></i> Send
                        </button>
                        <input type="file" id="fileInput" class="hidden" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                    </form>
                </div>
            </div>
        </div>
</div>

<!-- New Message Modal (Tailwind) -->
<div id="newMessageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">New Message</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('newMessageModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="newMessageForm">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Recipient</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md" id="recipientSelect" required>
                    <option value="">Choose a customer...</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md" id="newMessageText" rows="4" placeholder="Type your message..." required></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Attachment (optional)</label>
                <input type="file" class="w-full px-3 py-2 border border-gray-300 rounded-md" id="newMessageFile" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 border border-gray-300 rounded-md hover:bg-gray-300" onclick="closeModal('newMessageModal')">Cancel</button>
                <button type="submit" form="newMessageForm" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Send Message</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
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
    const openBtn = document.getElementById('openNewMessage');
    if (openBtn) openBtn.addEventListener('click', () => showModal('newMessageModal'));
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
            <li class="px-4 py-6 text-center text-gray-500">
                <i class="fas fa-comments text-2xl mb-2 opacity-50"></i>
                <div>No conversations yet</div>
            </li>
        `;
        return;
    }
    conversations.forEach(conv => {
        const li = document.createElement('li');
        li.className = `group cursor-pointer px-4 py-3 flex items-start gap-3 hover:bg-gray-50 border-b border-gray-100`;
        li.dataset.userId = conv.sender_id;
        const time = new Date(conv.last_message_time).toLocaleString('en-US', { hour: '2-digit', minute: '2-digit', month: 'short', day: 'numeric', hour12: true });
        li.innerHTML = `
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-gray-900 truncate">${conv.sender_name}</span>
                    <span class="text-xs text-gray-400 ml-3 whitespace-nowrap">${time}</span>
                </div>
                <p class="text-sm text-gray-500 mt-0.5 line-clamp-1">${conv.last_message || ''}</p>
            </div>
            ${conv.unread_count > 0 ? `<span class="ml-2 inline-flex items-center justify-center min-w-[1.5rem] h-6 px-2 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700">${conv.unread_count}</span>` : ''}
        `;
        li.addEventListener('click', () => selectConversation(conv.sender_id));
        conversationsList.appendChild(li);
    });
}

// Select conversation
function selectConversation(userId) {
    currentConversation = userId;
    
    // Update active state styles
    document.querySelectorAll('#conversationsList > li').forEach(item => {
        item.classList.remove('bg-indigo-50');
        item.classList.remove('border-l-4');
        item.classList.remove('border-indigo-600');
    });
    const active = document.querySelector(`[data-user-id="${userId}"]`);
    if (active) {
        active.classList.add('bg-indigo-50', 'border-l-4', 'border-indigo-600');
    }
    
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
            <div class="text-center text-gray-500 mt-16">
                <i class="fas fa-comment text-3xl mb-2 opacity-50"></i>
                <div>No Messages Yet</div>
                <p class="text-sm">Start the conversation by sending a message</p>
            </div>
        `;
    } else {
        messages.forEach(message => {
            const isSent = message.sender_id == {{ auth()->id() }};
            const wrapper = document.createElement('div');
            wrapper.className = `flex ${isSent ? 'justify-end' : 'justify-start'} mb-3`;
            const time = new Date(message.created_at).toLocaleString('en-US', { hour: '2-digit', minute: '2-digit', month: 'short', day: 'numeric' });
            let attachmentHtml = '';
            if (message.attachment_url) {
                const originalFileName = message.original_filename || message.attachment_url.split('/').pop();
                const fileExtension = originalFileName.split('.').pop().toLowerCase();
                const isImage = ['jpg','jpeg','png','gif','webp'].includes(fileExtension);
                if (isImage) {
                    attachmentHtml = `
                        <div class="mt-2">
                            <img src="${message.attachment_url}" alt="${originalFileName}" class="max-w-xs rounded-lg border border-gray-200 cursor-pointer" onclick="window.open('${message.attachment_url}','_blank')" />
                        </div>
                    `;
                } else {
                    const iconClass = fileExtension === 'pdf' ? 'fa-file-pdf' : (['doc','docx'].includes(fileExtension) ? 'fa-file-word' : (fileExtension === 'txt' ? 'fa-file-lines' : 'fa-file'));
                    attachmentHtml = `
                        <a href="${message.attachment_url}" target="_blank" class="mt-2 inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm bg-gray-50 border-gray-200 text-gray-700">
                            <i class="fas ${iconClass}"></i>
                            <span class="truncate max-w-[180px]">${originalFileName}</span>
                        </a>
                    `;
                }
            }
            const showContent = message.content && message.content !== '[Attachment]';
            wrapper.innerHTML = `
                <div class="max-w-[75%] ${isSent ? 'bg-indigo-600 text-white rounded-2xl rounded-br-sm' : 'bg-gray-100 text-gray-900 rounded-2xl rounded-bl-sm'} px-4 py-2 shadow">
                    ${showContent ? `<div class="whitespace-pre-line">${message.content}</div>` : ''}
                    ${attachmentHtml}
                    <div class="text-[11px] opacity-80 mt-1 ${isSent ? 'text-right' : 'text-left'}">${time}</div>
                </div>
            `;
            chatMessages.appendChild(wrapper);
        });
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
            closeModal('newMessageModal');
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

// Simple modal helpers
function showModal(id){ document.getElementById(id).classList.remove('hidden'); }
function closeModal(id){ document.getElementById(id).classList.add('hidden'); }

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
