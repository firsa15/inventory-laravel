@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-robot"></i> AI Chatbot Assistant</h4>
                </div>
                <div class="card-body">
                    <div class="chat-container" id="chatContainer">
                        <div class="welcome-message">
                            <i class="fas fa-robot fa-3x text-primary mb-3"></i>
                            <h5>Selamat Datang di AI Chatbot!</h5>
                            <p>Saya siap membantu Anda dengan informasi inventory. Silakan tanyakan sesuatu!</p>
                        </div>
                    </div>

                    <div class="chat-input-container">
                        <form id="chatForm">
                            <div class="input-group">
                                <input type="text"
                                       class="form-control"
                                       id="userMessage"
                                       placeholder="Ketik pertanyaan Anda..."
                                       autocomplete="off"
                                       required>
                                <button class="btn btn-primary" type="submit" id="sendBtn">
                                    <i class="fas fa-paper-plane"></i> Kirim
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chat-container {
    height: 500px;
    overflow-y: auto;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 20px;
    margin-bottom: 20px;
}

.welcome-message {
    text-align: center;
    padding: 50px 20px;
    color: #6c757d;
}

.chat-message {
    margin-bottom: 15px;
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.user-message {
    text-align: right;
}

.user-message .message-bubble {
    display: inline-block;
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border-radius: 15px 15px 0 15px;
    max-width: 70%;
    word-wrap: break-word;
}

.bot-message .message-bubble {
    display: inline-block;
    background-color: white;
    color: #333;
    padding: 10px 15px;
    border-radius: 15px 15px 15px 0;
    max-width: 70%;
    word-wrap: break-word;
    border: 1px solid #dee2e6;
}

.typing-indicator {
    display: inline-block;
    padding: 10px 15px;
}

.typing-indicator span {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #999;
    margin-right: 3px;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

.chat-input-container {
    position: sticky;
    bottom: 0;
    background-color: white;
    padding-top: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const userMessageInput = document.getElementById('userMessage');
    const chatContainer = document.getElementById('chatContainer');
    const sendBtn = document.getElementById('sendBtn');

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const message = userMessageInput.value.trim();
        if (!message) return;

        // Tampilkan pesan user
        addMessage(message, 'user');
        userMessageInput.value = '';

        // Tampilkan typing indicator
        const typingId = showTypingIndicator();

        // Disable input
        sendBtn.disabled = true;
        userMessageInput.disabled = true;

        try {
            // Kirim ke API
            const response = await fetch('{{ route('chatbot.send') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();

            // Hapus typing indicator
            removeTypingIndicator(typingId);

            // Tampilkan response bot
            if (data.reply) {
                addMessage(data.reply, 'bot');
            } else {
                addMessage('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
            }
        } catch (error) {
            removeTypingIndicator(typingId);
            addMessage('Maaf, terjadi kesalahan koneksi.', 'bot');
        }

        // Enable input
        sendBtn.disabled = false;
        userMessageInput.disabled = false;
        userMessageInput.focus();
    });

    function addMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${type}-message`;

        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = 'message-bubble';
        bubbleDiv.textContent = message;

        messageDiv.appendChild(bubbleDiv);
        chatContainer.appendChild(messageDiv);

        // Scroll ke bawah
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chat-message bot-message';
        typingDiv.id = 'typing-indicator-' + Date.now();

        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = 'typing-indicator';
        bubbleDiv.innerHTML = '<span></span><span></span><span></span>';

        typingDiv.appendChild(bubbleDiv);
        chatContainer.appendChild(typingDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        return typingDiv.id;
    }

    function removeTypingIndicator(id) {
        const element = document.getElementById(id);
        if (element) {
            element.remove();
        }
    }
});
</script>
@endsection
