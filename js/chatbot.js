document.addEventListener("DOMContentLoaded", function () {
    // Get user_id from hidden input or JS global
    function getUserId() {
        var input = document.getElementById('chat-user-id');
        if (input) return input.value;
        if (window.USER_ID) return window.USER_ID;
        return '';
    }

    const chatbox = document.getElementById("chatbox");
    // Load chat history from backend
    function loadChatHistory() {
        fetch('php/fetch_user_chat.php')
            .then(res => res.json())
            .then(data => {
                const messages = data.messages || [];
                chatbox.innerHTML = '';
                if (messages.length === 0) {
                    // Personalized greeting if no chat history
                    fetch('php/get_user_fname.php')
                        .then(res => res.json())
                        .then(data => {
                            let fname = data.fname ? data.fname : '';
                            let greet = fname ? `<strong>AI:</strong> Hello, ${fname}! Welcome to SmartPark.<br>` : `<strong>AI:</strong> Welcome to SmartPark.<br>`;
                            greet += `You can ask about available slots today or on a specific date.<br>Sample: <i>Available slots sa 2026-01-10</i>`;
                            chatbox.innerHTML = `<p>${greet}</p>`;
                        })
                        .catch(() => {
                            chatbox.innerHTML = `<p><strong>AI:</strong> Welcome to SmartPark.<br>You can ask about available slots today or on a specific date.<br>Sample: <i>Available slots sa 2026-01-10</i></p>`;
                        });
                    return;
                }
                messages.forEach(msg => {
                    let senderLabel = '';
                    let style = '';
                    let avatar = '';
                    if (msg.sender === 'user') {
                        senderLabel = '<strong>You:</strong>';
                        style = "text-align:right;";
                    } else if (msg.sender === 'ai') {
                        senderLabel = "<img src='https://cdn-icons-png.flaticon.com/512/4712/4712027.png' alt='AI' style='width:24px;height:24px;margin-right:8px;border-radius:50%;'><strong>AI:</strong>";
                        style = "display:flex;align-items:center;";
                    } else if (msg.sender === 'admin') {
                        senderLabel = "<span style='color:#d32f2f;font-weight:600;'>Admin:</span>";
                        style = "display:flex;align-items:center;";
                    }
                    chatbox.innerHTML += `<p style='${style}'>${senderLabel} ${msg.message} <span style='color:#888;font-size:0.85em;margin-left:8px;'>${msg.created_at ? msg.created_at.substring(11,16) : ''}</span></p>`;
                });
                chatbox.scrollTop = chatbox.scrollHeight;
            });
    }
    loadChatHistory();
    // Auto-refresh chat every 3 seconds for new admin/AI replies
    setInterval(loadChatHistory, 3000);

    // Send message to backend and display response with typing animation and AI avatar
    function getTimestamp() {
        const now = new Date();
        return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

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
        const userId = getUserId();
        fetch(`php/chatbot_api.php?message=${encodeURIComponent(msg)}&user_id=${encodeURIComponent(userId)}`)
            .then(res => res.json())
            .then(data => {
                setTimeout(() => {
                    // Remove typing animation
                    const typingElem = document.getElementById(typingId);
                    if (typingElem) typingElem.remove();
                    // Only show AI response if not admin takeover
                    if (data.response && data.response !== "(Admin is currently handling your chat)") {
                        const aiTime = getTimestamp();
                        chatbox.innerHTML += `<p style='display:flex;align-items:center;'><img src='https://cdn-icons-png.flaticon.com/512/4712/4712027.png' alt='AI' style='width:24px;height:24px;margin-right:8px;border-radius:50%;'><strong>AI:</strong> ${data.response} <span style='color:#888;font-size:0.85em;margin-left:8px;'>${aiTime}</span></p>`;
                        // Contextual follow-up suggestions
                        let followup = "";
                        if (data.response && data.response.toLowerCase().includes("available slot")) {
                            followup = `<div style='margin:8px 0 0 32px;color:#137333;font-size:0.98em;'>Would you like to reserve a slot now? <button style='background:#008080;color:#fff;border:none;border-radius:6px;padding:4px 12px;margin-left:8px;cursor:pointer;' onclick='document.getElementById(\"reserveForm\").scrollIntoView({behavior: \"smooth\"});'>Reserve Now</button></div>`;
                        } else if (data.response && data.response.toLowerCase().includes("how to reserve")) {
                            followup = `<div style='margin:8px 0 0 32px;color:#137333;font-size:0.98em;'>Do you need help with the reservation form? <button style='background:#008080;color:#fff;border:none;border-radius:6px;padding:4px 12px;margin-left:8px;cursor:pointer;' onclick='document.getElementById(\"reserveForm\").scrollIntoView({behavior: \"smooth\"});'>Go to Reservation</button></div>`;
                        }
                        if (followup) chatbox.innerHTML += followup;
                    }
                    chatbox.scrollTop = chatbox.scrollHeight;
                    // Always reload chat history after sending
                    loadChatHistory();
                }, 500); // Faster update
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

    // Quick button handler
    document.querySelectorAll('.chatbot-quick-btn').forEach(btn => {
        btn.onclick = function() {
            const msg = btn.getAttribute('data-msg');
            sendMessage(msg);
        };
    });

    // Send button handler
    document.getElementById("send-button").addEventListener("click", function() {
        const msg = document.getElementById("user-input").value;
        sendMessage(msg);
        document.getElementById("user-input").value = "";
    });

    // Enter key handler
    document.getElementById("user-input").addEventListener("keypress", function(event) {
        if (event.key === "Enter") {
            const msg = document.getElementById("user-input").value;
            sendMessage(msg);
            document.getElementById("user-input").value = "";
        }
    });
});