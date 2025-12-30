<!-- Chatbot Styles -->
<style>
    .chatbot-icon {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 60px;
        height: 60px;
        background-color: #4a0b0b;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        z-index: 1000;
        transition: transform 0.3s ease;
    }
    .chatbot-icon:hover {
        transform: scale(1.1);
    }
    .chatbot-icon i {
        color: white;
        font-size: 24px;
    }
    .chatbot-window {
        position: fixed;
        bottom: 90px;
        right: 20px;
        width: 350px;
        height: 500px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        display: none;
        flex-direction: column;
        z-index: 1000;
    }
    .chatbot-header {
        background-color: #4a0b0b;
        color: white;
        padding: 15px;
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chatbot-messages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background-color: #f8f9fa;
    }
    .message {
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 10px;
        max-width: 80%;
    }
    .message.user {
        background-color: #4a0b0b;
        color: white;
        align-self: flex-end;
        margin-left: auto;
    }
    .message.bot {
        background-color: #e9ecef;
        color: black;
    }
    .chatbot-input {
        padding: 15px;
        border-top: 1px solid #dee2e6;
        display: flex;
    }
    .chatbot-input input {
        flex: 1;
        border: 1px solid #dee2e6;
        border-radius: 20px;
        padding: 10px 15px;
        margin-right: 10px;
    }
    .chatbot-input button {
        background-color: #4a0b0b;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .chatbot-input button:hover {
        background-color: #7a1a1a;
    }
    .chatbot-input button:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }
    .typing-indicator {
        display: none;
        padding: 10px;
        background-color: #e9ecef;
        border-radius: 10px;
        max-width: 80%;
        margin-bottom: 10px;
    }
    .typing-indicator span {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #666;
        animation: typing 1.4s infinite;
    }
    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }
    .typing-indicator span:nth-child(3) {
        animation-delay: 0.4s;
    }
    @keyframes typing {
        0%, 60%, 100% {
            transform: translateY(0);
        }
        30% {
            transform: translateY(-10px);
        }
    }
</style>

<!-- Chatbot HTML -->
<div class="chatbot-icon" id="chatbotIcon">
    <i class="bi bi-chat-dots"></i>
</div>
<div class="chatbot-window" id="chatbotWindow">
    <div class="chatbot-header">
        <span>Chatbot AI Hỗ Trợ</span>
        <button class="btn-close btn-close-white" id="closeChatbot"></button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="message bot">Chào bạn! Mình là chatbot AI của Shop Thời Trang. Tôi có thể giúp bạn tìm hiểu về sản phẩm và tư vấn mua hàng. Bạn cần hỗ trợ gì hôm nay? 😊</div>
    </div>
    <div class="typing-indicator" id="typingIndicator">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div class="chatbot-input">
        <input type="text" id="chatbotInput" placeholder="Nhập tin nhắn...">
        <button id="sendMessage"><i class="bi bi-send"></i></button>
    </div>
</div>

<!-- Chatbot JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbotIcon = document.getElementById('chatbotIcon');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const closeChatbot = document.getElementById('closeChatbot');
    const chatbotInput = document.getElementById('chatbotInput');
    const sendMessage = document.getElementById('sendMessage');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const typingIndicator = document.getElementById('typingIndicator');

    function addMessage(content, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = content;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function showTyping() {
        typingIndicator.style.display = 'block';
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function hideTyping() {
        typingIndicator.style.display = 'none';
    }

    function sendUserMessage() {
        const message = chatbotInput.value.trim();
        if (message) {
            addMessage(message, 'user');
            chatbotInput.value = '';
            sendMessage.disabled = true;
            showTyping();

            // Send message to AI
            fetch('/chat/ai', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: message,
                    session_id: 'chatbot_session_' + Date.now()
                })
            })
            .then(response => response.json())
            .then(data => {
                hideTyping();
                sendMessage.disabled = false;

                if (data.success) {
                    setTimeout(() => addMessage(data.response, 'bot'), 500);
                } else {
                    setTimeout(() => addMessage(data.response || 'Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.', 'bot'), 500);
                }
            })
            .catch(error => {
                hideTyping();
                sendMessage.disabled = false;
                console.error('Error:', error);
                setTimeout(() => addMessage('Xin lỗi, không thể kết nối đến máy chủ. Vui lòng thử lại sau.', 'bot'), 500);
            });
        }
    }

    chatbotIcon.addEventListener('click', () => {
        chatbotWindow.style.display = 'flex';
        chatbotIcon.style.display = 'none';
    });

    closeChatbot.addEventListener('click', () => {
        chatbotWindow.style.display = 'none';
        chatbotIcon.style.display = 'flex';
    });

    sendMessage.addEventListener('click', sendUserMessage);

    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendUserMessage();
        }
    });
});
</script>
