<!-- chatbot.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legal AI Chatbot | Legal Help Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/chatbot.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="navbar-placeholder"></div>
    <main class="chatbot-container">
        <div class="chat-header">
            <h2><i class="fas fa-robot"></i> Legal Assistant AI</h2>
            <p>Ask any legal question (not a substitute for lawyer advice)</p>
        </div>
        <div class="chat-messages" id="chat-messages">
            <div class="message bot">Hello! I'm your legal assistant. Ask me about rights, procedures, or legal terms.</div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="user-input" placeholder="e.g., What is a writ petition?" autocomplete="off">
            <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
        <div class="disclaimer">*For informational purposes only.</div>
    </main>
    <div id="footer-placeholder"></div>
    <script src="js/chatbot.js"></script>
    <script>
        fetch('components/navbar.html').then(res=>res.text()).then(data=>document.getElementById('navbar-placeholder').innerHTML=data);
        fetch('components/footer.html').then(res=>res.text()).then(data=>document.getElementById('footer-placeholder').innerHTML=data);
    </script>
</body>
</html>