@extends('layouts.app')

@section('title', 'Messages - Moonchild Bespoke Accessories')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/public.css') }}">
<style>
.messages-container {
    max-width: 800px;
    margin: 2rem auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    overflow: hidden;
}

.messages-header {
    background: linear-gradient(135deg, #f4005e 0%, #d60050 100%);
    color: white;
    padding: 1.5rem;
    text-align: center;
}

.messages-header h1 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.messages-header p {
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.messages-content {
    padding: 1.5rem;
    height: 500px;
    display: flex;
    flex-direction: column;
}

.messages-list {
    flex: 1;
    overflow-y: auto;
    margin-bottom: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    max-height: 350px;
}

.message-entry {
    margin-bottom: 1rem;
    display: flex;
}

.customer-message {
    justify-content: flex-end;
}

.admin-message {
    justify-content: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    position: relative;
}

.customer-message .message-bubble {
    background: #f4005e;
    color: white;
    border-bottom-right-radius: 4px;
}

.admin-message .message-bubble {
    background: white;
    color: #333;
    border: 1px solid #e9ecef;
    border-bottom-left-radius: 4px;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.7;
    margin-top: 0.5rem;
}

.message-input-container {
    display: flex;
    gap: 0.5rem;
    align-items: flex-end;
}

.message-input {
    flex: 1;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 0.75rem;
    resize: none;
    font-family: inherit;
}

.message-input:focus {
    outline: none;
    border-color: #f4005e;
    box-shadow: 0 0 0 2px rgba(244, 0, 94, 0.1);
}

.send-button {
    background: #f4005e;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.send-button:hover {
    background: #d60050;
}

.send-button:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.file-input-container {
    position: relative;
    display: inline-block;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-input-label {
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    display: inline-block;
}

.file-input-label:hover {
    background: #5a6268;
}

.no-messages {
    text-align: center;
    padding: 2rem;
    color: #6c757d;
}

.no-messages i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.attachment-preview {
    margin-top: 0.5rem;
    padding: 0.5rem;
    background: rgba(255,255,255,0.1);
    border-radius: 4px;
    font-size: 0.8rem;
}

.attachment-preview img {
    max-width: 200px;
    max-height: 150px;
    border-radius: 4px;
    margin-top: 0.5rem;
}

@media (max-width: 768px) {
    .messages-container {
        margin: 1rem;
    }
    
    .messages-content {
        height: 400px;
    }
    
    .messages-list {
        max-height: 250px;
    }
    
    .message-bubble {
        max-width: 85%;
    }
}
</style>
@endsection

@section('content')
<div class="messages-container">
    <div class="messages-header">
        <h1><i class="fas fa-comments"></i> Messages</h1>
        <p>Chat with our support team</p>
    </div>
    
    <div class="messages-content">
        <div id="messagesList" class="messages-list">
            <div class="no-messages">
                <i class="fas fa-comments"></i>
                <p>Loading messages...</p>
            </div>
        </div>
        
        <form id="messageForm" class="message-input-container">
            <div class="file-input-container">
                <input type="file" id="fileInput" class="file-input" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif,.webp">
                <label for="fileInput" class="file-input-label">
                    <i class="fas fa-paperclip"></i>
                </label>
            </div>
            
            <textarea 
                id="messageInput" 
                class="message-input" 
                placeholder="Type your message here..." 
                rows="3"
                maxlength="1000"
            ></textarea>
            
            <button type="submit" id="sendButton" class="send-button">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<div id="attachmentPreview" class="attachment-preview" style="display: none;"></div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// SweetAlert Toast Function
function showToast(message, type = 'success') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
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

let selectedFile = null;

document.addEventListener('DOMContentLoaded', function() {
    loadMessages();
    
    // Auto-refresh messages every 30 seconds
    setInterval(loadMessages, 30000);
    
    // File input change
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                showToast('File size must be less than 5MB', 'error');
                e.target.value = '';
                return;
            }
            
            // Check file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'];
            if (!allowedTypes.includes(file.type)) {
                showToast('Invalid file type. Only PDF, Word documents, text files, and images are allowed.', 'error');
                e.target.value = '';
                return;
            }
            
            selectedFile = file;
            showAttachmentPreview(file);
        }
    });
    
    // Message form submit
    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });
    
    // Enter key to send (Shift+Enter for new line)
    document.getElementById('messageInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
});

function loadMessages() {
    fetch('{{ route("messages.get") }}')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayMessages(data.messages);
            } else {
                console.error('Error loading messages:', data.message);
            }
        })
        .catch(error => {
            console.error('Error loading messages:', error);
        });
}

function displayMessages(messages) {
    const container = document.getElementById('messagesList');
    
    if (messages.length === 0) {
        container.innerHTML = '<div class="no-messages"><i class="fas fa-comments"></i><p>No messages yet. Start a conversation!</p></div>';
        return;
    }
    
    container.innerHTML = '';
    
    messages.forEach(message => {
        const messageEntry = document.createElement('div');
        messageEntry.className = `message-entry ${message.sender_id === {{ Auth::id() }} ? 'customer-message' : 'admin-message'}`;
        
        const time = new Date(message.created_at).toLocaleString();
        const senderName = message.sender_id === {{ Auth::id() }} ? 'You' : 'Support Team';
        
        let attachmentHtml = '';
        if (message.attachment_url) {
            // Get original filename from message data or extract from URL
            const originalFileName = message.original_filename || message.attachment_url.split('/').pop();
            const fileExtension = originalFileName.split('.').pop().toLowerCase();
            const isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension);
            
            console.log('Processing customer attachment:', {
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
        
        messageEntry.innerHTML = `
            <div class="message-bubble">
                ${showContent ? `<div>${message.content}</div>` : ''}
                ${attachmentHtml}
                <div class="message-time">${senderName} • ${time}</div>
            </div>
        `;
        
        container.appendChild(messageEntry);
    });
    
    // Scroll to bottom
    container.scrollTop = container.scrollHeight;
}

function showAttachmentPreview(file) {
    const preview = document.getElementById('attachmentPreview');
    const reader = new FileReader();
    
    reader.onload = function(e) {
        if (file.type.startsWith('image/')) {
            preview.innerHTML = `
                <div>
                    <strong>Selected file:</strong> ${file.name}
                    <img src="${e.target.result}" style="max-width: 200px; max-height: 150px; border-radius: 4px; margin-top: 0.5rem;">
                </div>
            `;
        } else {
            preview.innerHTML = `
                <div>
                    <strong>Selected file:</strong> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)
                </div>
            `;
        }
        preview.style.display = 'block';
    };
    
    reader.readAsDataURL(file);
}

function clearAttachment() {
    document.getElementById('fileInput').value = '';
    document.getElementById('attachmentPreview').style.display = 'none';
    selectedFile = null;
}

async function sendMessage() {
    const messageInput = document.getElementById('messageInput');
    const content = messageInput.value.trim();
    
    if (!content && !selectedFile) {
        showToast('Please enter a message or select a file', 'error');
        return;
    }
    
    const sendButton = document.getElementById('sendButton');
    sendButton.disabled = true;
    sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    try {
        const formData = new FormData();
        formData.append('content', content);
        
        if (selectedFile) {
            formData.append('attachment', selectedFile);
        }
        
        const response = await fetch('{{ route("messages.send") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            messageInput.value = '';
            clearAttachment();
            await loadMessages();
            showToast('Message sent successfully!');
        } else {
            showToast(data.message || 'Failed to send message', 'error');
        }
    } catch (error) {
        console.error('Error sending message:', error);
        showToast('Failed to send message', 'error');
    } finally {
        sendButton.disabled = false;
        sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
    }
}
</script>
@endsection
