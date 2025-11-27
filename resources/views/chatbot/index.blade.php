@extends('layouts.app')

@section('title', 'Chatbot AI - Smart Scheduler')

@section('content')
<div class="content-section">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-robot"></i> Chatbot AI Assistant</h1>
        <a href="{{ route('settings') }}" class="btn btn-outline-secondary">
            <i class="fas fa-cog"></i> Settings
        </a>
    </div>

    @php
        $hasApiKey = $user->open_router_api_key || config('services.open_router.api_key');
    @endphp
    
    @if(!$hasApiKey)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> 
            Open Router API key belum diatur. 
            <a href="{{ route('settings') }}">Set API key di Settings</a> terlebih dahulu.
        </div>
    @elseif(!$user->open_router_api_key && config('services.open_router.api_key'))
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            Menggunakan default API key. Anda bisa set API key pribadi di <a href="{{ route('settings') }}">Settings</a>.
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div id="chatContainer" style="height: 500px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1rem; margin-bottom: 1rem; background-color: #f8f9fa;">
                <div id="chatMessages">
                    <div class="message bot-message mb-3">
                        <div class="d-flex align-items-start">
                            <div class="avatar me-2">
                                <i class="fas fa-robot fa-2x text-primary"></i>
                            </div>
                            <div class="message-content">
                                <div class="card">
                                    <div class="card-body">
                                        <strong>AI Assistant:</strong>
                                        <p class="mb-0">Halo! Saya adalah asisten AI Anda. Saya bisa membantu Anda dengan:</p>
                                        <ul class="mb-0 mt-2">
                                            <li>Saran konten dan strategi posting</li>
                                            <li>Analisis performa konten</li>
                                            <li>Tips meningkatkan engagement</li>
                                            <li>Manajemen jadwal posting</li>
                                            <li>Dan banyak lagi!</li>
                                        </ul>
                                        <p class="mb-0 mt-2">Silakan tanyakan apa saja yang ingin Anda ketahui.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form id="chatForm" class="d-flex gap-2">
                @csrf
                @php
                    $hasApiKey = $user->open_router_api_key || config('services.open_router.api_key');
                @endphp
                <input type="text" 
                       id="messageInput" 
                       class="form-control" 
                       placeholder="Ketik pesan Anda di sini..." 
                       required
                       {{ !$hasApiKey ? 'disabled' : '' }}>
                <button type="submit" 
                        class="btn btn-primary" 
                        id="sendButton"
                        {{ !$hasApiKey ? 'disabled' : '' }}>
                    <i class="fas fa-paper-plane"></i> Kirim
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.message {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.user-message .message-content {
    margin-left: auto;
    max-width: 70%;
}

.bot-message .message-content {
    max-width: 70%;
}

.user-message .card {
    background-color: #007bff;
    color: white;
}

.bot-message .card {
    background-color: white;
}

#chatContainer {
    scroll-behavior: smooth;
}

#chatContainer::-webkit-scrollbar {
    width: 8px;
}

#chatContainer::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#chatContainer::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

#chatContainer::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const chatMessages = document.getElementById('chatMessages');
    const chatContainer = document.getElementById('chatContainer');
    const sendButton = document.getElementById('sendButton');

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;

        // Disable input while processing
        messageInput.disabled = true;
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

        // Add user message to chat
        addMessage(message, 'user');

        // Clear input
        messageInput.value = '';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            
            const response = await fetch('{{ route("chatbot.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();

            if (data.success) {
                addMessage(data.reply, 'bot');
            } else {
                addMessage('Maaf, terjadi kesalahan: ' + (data.error || 'Unknown error'), 'bot', true);
            }
        } catch (error) {
            addMessage('Terjadi kesalahan saat mengirim pesan. Pastikan API key sudah diatur dengan benar.', 'bot', true);
        } finally {
            // Re-enable input
            messageInput.disabled = false;
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim';
            messageInput.focus();
        }
    });

    function addMessage(text, type, isError = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}-message mb-3`;
        
        const icon = type === 'user' ? 'fas fa-user' : 'fas fa-robot';
        const iconColor = type === 'user' ? 'text-white' : (isError ? 'text-danger' : 'text-primary');
        const cardBg = type === 'user' ? 'bg-primary text-white' : (isError ? 'bg-danger text-white' : 'bg-white');
        
        messageDiv.innerHTML = `
            <div class="d-flex align-items-start ${type === 'user' ? 'justify-content-end' : ''}">
                ${type === 'bot' ? `
                    <div class="avatar me-2">
                        <i class="${icon} fa-2x ${iconColor}"></i>
                    </div>
                ` : ''}
                <div class="message-content ${type === 'user' ? 'text-end' : ''}">
                    <div class="card ${cardBg}">
                        <div class="card-body">
                            ${type === 'user' ? '<strong>Anda:</strong><br>' : '<strong>AI Assistant:</strong><br>'}
                            <p class="mb-0" style="white-space: pre-wrap;">${escapeHtml(text)}</p>
                        </div>
                    </div>
                </div>
                ${type === 'user' ? `
                    <div class="avatar ms-2">
                        <i class="${icon} fa-2x ${iconColor}"></i>
                    </div>
                ` : ''}
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function scrollToBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // Focus input on load
    messageInput.focus();
});
</script>
@endsection

