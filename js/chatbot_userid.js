// Get user_id from a hidden input or JS variable
function getUserId() {
    // Try to get from a hidden input (recommended to add in your HTML)
    var input = document.getElementById('chat-user-id');
    if (input) return input.value;
    // Or fallback to a JS global variable (set on login)
    if (window.USER_ID) return window.USER_ID;
    return '';
}

// Update sendMessage to include user_id in request
function sendMessage(msg) {
    if (!msg || msg.trim() === "") return;
    const userTime = getTimestamp();
    chatbox.innerHTML += `<p style='text-align:right;'><strong>You:</strong> ${msg} <span style='color:#888;font-size:0.85em;margin-left:8px;'>${userTime}</span></p>`;
    // Typing animation with loading spinner
    const typingId = 'ai-typing';
    chatbox.innerHTML += `<p id='${typingId}' style='display:flex;align-items:center;'><img src='https://cdn-icons-png.flaticon.com/512/4712/4712027.png' alt='AI' style='width:24px;height:24px;margin-right:8px;border-radius:50%;'> <span>AI is typing...</span> <span style='margin-left:10px;'><span class='chatbot-spinner' style='display:inline-block;width:18px;height:18px;border:3px solid #008080;border-top:3px solid #fff;border-radius:50%;animation:spin 1s linear infinite;'></span></span></p>`;
    chatbox.scrollTop = chatbox.scrollHeight;
    // Add spinner CSS
    if (!document.getElementById('chatbot-spinner-style')) {
        const style = document.createElement('style');
        style.id = 'chatbot-spinner-style';
        style.innerHTML = `@keyframes spin { 0% { transform: rotate(0deg);} 100% {transform: rotate(360deg);} }`;
        document.head.appendChild(style);
    }
    // Pass user_id in request
    const userId = getUserId();
    fetch(`php/chatbot_api.php?message=${encodeURIComponent(msg)}&user_id=${encodeURIComponent(userId)}`)
        .then(res => res.json())
        .then(data => {
            setTimeout(() => {
                const typingElem = document.getElementById(typingId);
                if (typingElem) typingElem.remove();
                if (data.response && data.response !== "(Admin is currently handling your chat)") {
                    const aiTime = getTimestamp();
                    chatbox.innerHTML += `<p style='display:flex;align-items:center;'><img src='https://cdn-icons-png.flaticon.com/512/4712/4712027.png' alt='AI' style='width:24px;height:24px;margin-right:8px;border-radius:50%;'><strong>AI:</strong> ${data.response} <span style='color:#888;font-size:0.85em;margin-left:8px;'>${aiTime}</span></p>`;
                }
                chatbox.scrollTop = chatbox.scrollHeight;
                loadChatHistory();
            }, 500);
        })
        .catch(() => {
            setTimeout(() => {
                const typingElem = document.getElementById(typingId);
                if (typingElem) typingElem.remove();
                chatbox.innerHTML += `<p style='display:flex;align-items:center;'><img src='https://cdn-icons-png.flaticon.com/512/4712/4712027.png' alt='AI' style='width:24px;height:24px;margin-right:8px;border-radius:50%;'><strong>AI:</strong> Error fetching response.</p>`;
                chatbox.scrollTop = chatbox.scrollHeight;
                loadChatHistory();
            }, 500);
        });
}
