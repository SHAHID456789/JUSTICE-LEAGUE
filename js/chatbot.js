// js/chatbot.js
document.addEventListener('DOMContentLoaded', () => {
    const chatMessages = document.getElementById('chat-messages');
    const userInput = document.getElementById('user-input');
    const sendBtn = document.getElementById('send-btn');

    function addMessage(text, isUser = false) {
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('message', isUser ? 'user' : 'bot');
        msgDiv.textContent = text;
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    async function getBotReply(question) {
        // Simulate AI response using local FAQ data
        try {
            const res = await fetch('data/faq.json');
            const faq = await res.json();
            const lowerQ = question.toLowerCase();
            const match = faq.find(item => lowerQ.includes(item.keyword) || item.question.toLowerCase().includes(lowerQ));
            if(match) return match.answer;
            return "I'm not certain. Please consult a legal professional or rephrase your question. I can help with basic rights, court procedures, legal terms.";
        } catch(e) {
            return "I'm having trouble connecting. Please try again.";
        }
    }

    sendBtn.addEventListener('click', async () => {
        const text = userInput.value.trim();
        if(!text) return;
        addMessage(text, true);
        userInput.value = '';
        const reply = await getBotReply(text);
        addMessage(reply, false);
    });

    userInput.addEventListener('keypress', (e) => {
        if(e.key === 'Enter') sendBtn.click();
    });
});