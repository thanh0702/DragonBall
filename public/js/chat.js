// Chatbot JavaScript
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

    function typeMessage(content, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        chatbotMessages.appendChild(messageDiv);
        const words = content.split(' ');
        let wordIndex = 0;
        const interval = setInterval(() => {
            if (wordIndex < words.length) {
                messageDiv.textContent += words[wordIndex] + ' ';
                wordIndex++;
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            } else {
                clearInterval(interval);
            }
        }, 200); // Adjust speed here, 200ms per word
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
                    setTimeout(() => typeMessage(data.response, 'bot'), 500);
                } else {
                    setTimeout(() => typeMessage(data.response || 'Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.', 'bot'), 500);
                }
            })
            .catch(error => {
                hideTyping();
                sendMessage.disabled = false;
                console.error('Error:', error);
                setTimeout(() => typeMessage('Xin lỗi, không thể kết nối đến máy chủ. Vui lòng thử lại sau.', 'bot'), 500);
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
